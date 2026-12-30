<?php
// Frases da saudação dinâmica: estoque no banco, abastecido pelo Gemini.
class saudacaoModel {
    private const MINIMO = 3;     // abaixo disso (para o momento atual) pede um novo lote
    private const PAUSA  = 10;  // segundos entre duas tentativas, para não gastar requisições
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("127.0.0.1", "root", "12345", "projeto_x", 3308);
        if ($this->conn->connect_error) {
            die("Erro de conexão: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
        $this->conn->query("CREATE TABLE IF NOT EXISTS SAUDACOES_DINAMICAS (
            ID INT AUTO_INCREMENT PRIMARY KEY,
            TEXTO VARCHAR(100) NOT NULL,
            PERIODO VARCHAR(10) NOT NULL DEFAULT 'qualquer',
            DIA_SEMANA TINYINT NULL,
            DATA_ESPECIAL CHAR(5) NULL
        )");
    }

    // Momento atual no horário de São Paulo: período, dia da semana (0 = domingo) e mês-dia
    private function momento(): array {
        $agora = new DateTime('now', new DateTimeZone('America/Sao_Paulo'));
        $hora = (int) $agora->format('G');
        $periodo = $hora >= 5 && $hora < 12 ? 'manha' : ($hora >= 12 && $hora < 18 ? 'tarde' : 'noite');
        return [$periodo, (int) $agora->format('w'), $agora->format('m-d'), $agora];
    }

    private const FILTRO = "PERIODO IN (?, 'qualquer')
        AND (DIA_SEMANA IS NULL OR DIA_SEMANA = ?)
        AND (DATA_ESPECIAL IS NULL OR DATA_ESPECIAL = ?)";

    public function precisaRepor(): bool {
        [$periodo, $dia, $data] = $this->momento();
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM SAUDACOES_DINAMICAS WHERE " . self::FILTRO);
        $stmt->bind_param("sis", $periodo, $dia, $data);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_row()[0];
        $stmt->close();
        return $total < self::MINIMO;
    }

    // Pega uma frase que combine com o momento e a apaga: só sai do banco o que foi usado
    public function usarFrase(): ?string {
        [$periodo, $dia, $data] = $this->momento();

        for ($tentativa = 0; $tentativa < 3; $tentativa++) {
            // Prioridade: frase da data especial, depois do dia da semana, depois as gerais
            $stmt = $this->conn->prepare("SELECT ID, TEXTO FROM SAUDACOES_DINAMICAS WHERE " . self::FILTRO . "
                ORDER BY DATA_ESPECIAL IS NULL, DIA_SEMANA IS NULL, RAND() LIMIT 1");
            $stmt->bind_param("sis", $periodo, $dia, $data);
            $stmt->execute();
            $frase = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$frase) {
                return null;
            }

            $apagar = $this->conn->prepare("DELETE FROM SAUDACOES_DINAMICAS WHERE ID = ?");
            $apagar->bind_param("i", $frase['ID']);
            $apagar->execute();
            $minha = $apagar->affected_rows === 1; // outro usuário pode ter usado no mesmo instante
            $apagar->close();
            if ($minha) {
                return $frase['TEXTO'];
            }
        }
        return null;
    }

    // Pede um lote ao Gemini e guarda. Retorna null se deu certo, ou a mensagem do problema.
    public function reporFrases(): ?string {
        $arquivo = __DIR__ . '/../config/gemini.php';
        $config = is_file($arquivo) ? require $arquivo : [];
        if (empty($config['chave'])) {
            return 'A chave do Gemini ainda não foi configurada.';
        }
        if (!function_exists('curl_init')) {
            return 'A extensão curl do PHP está desativada.';
        }

        $trava = sys_get_temp_dir() . '/2doit_saudacoes';
        clearstatcache();
        if (is_file($trava) && time() - filemtime($trava) < self::PAUSA) {
            return 'Houve uma tentativa há pouco. Aguarde alguns segundos.';
        }
        touch($trava);

        $frases = $this->pedirAoGemini($config, $this->momento()[3]);
        if (!$frases) {
            return 'Não foi possível obter as saudações do Gemini agora.';
        }

        $stmt = $this->conn->prepare("INSERT INTO SAUDACOES_DINAMICAS (TEXTO, PERIODO, DIA_SEMANA, DATA_ESPECIAL) VALUES (?, ?, ?, ?)");
        $gravadas = 0;
        foreach ($frases as $f) {
            // A resposta da IA é conferida antes de ir para o banco
            $texto = is_array($f) && is_string($f['texto'] ?? null) ? trim($f['texto'], " \t\n\r,.!") : '';
            if ($texto === '' || !preg_match('/^.{1,60}$/u', $texto)) {
                continue;
            }
            $periodo = in_array($f['periodo'] ?? '', ['manha', 'tarde', 'noite'], true) ? $f['periodo'] : 'qualquer';
            $dia = is_int($f['dia_semana'] ?? null) && $f['dia_semana'] >= 0 && $f['dia_semana'] <= 6 ? $f['dia_semana'] : null;
            $data = is_string($f['data'] ?? null) && preg_match('/^(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/', $f['data']) ? $f['data'] : null;
            $stmt->bind_param("ssis", $texto, $periodo, $dia, $data);
            $stmt->execute();
            $gravadas++;
        }
        $stmt->close();

        if (!$gravadas) {
            return 'O Gemini respondeu em um formato inesperado.';
        }
        return null;
    }

    private function pedirAoGemini(array $config, DateTime $agora): array {
        $pedido = 'Hoje é ' . $agora->format('Y-m-d') . ' (Brasil). Crie 36 saudações curtas, variadas e criativas em português '
            . 'para a tela inicial de um organizador de tarefas, como as que assistentes de IA mostram acima da caixa de conversa. '
            . 'O site acrescenta ", Nome!" depois da frase: não use nomes nem pontuação no final, e no máximo 40 caracteres. '
            . 'A maioria deve valer para qualquer dia (8 de manhã, 8 à tarde, 8 à noite); algumas podem ser de dias da semana; '
            . 'e inclua frases para datas comemorativas dos próximos 30 dias. '
            . 'Responda somente um array JSON de objetos com: "texto", "periodo" ("manha", "tarde", "noite" ou "qualquer"), '
            . '"dia_semana" (0 = domingo a 6, ou null) e "data" ("MM-DD" da data comemorativa, ou null).';

        $curl = curl_init('https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($config['modelo']) . ':generateContent');
        curl_setopt_array($curl, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'x-goog-api-key: ' . $config['chave']],
            CURLOPT_POSTFIELDS     => json_encode([
                'contents'         => [['parts' => [['text' => $pedido]]]],
                'generationConfig' => ['responseMimeType' => 'application/json']
            ])
        ]);
        $resposta = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        if ($resposta === false || $status !== 200) {
            // Detalhe vai para o log do PHP (a chave não é registrada)
            error_log('Gemini: HTTP ' . $status . ' ' . curl_error($curl) . ' ' . substr((string) $resposta, 0, 300));
            return [];
        }

        $json = json_decode($resposta, true);
        $frases = json_decode($json['candidates'][0]['content']['parts'][0]['text'] ?? '', true);
        return is_array($frases) ? $frases : [];
    }
}
