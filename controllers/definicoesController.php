<?php
require_once __DIR__ . '/../models/definicoesModel.php';
require_once __DIR__ . '/../models/usuarioModel.php';
require_once __DIR__ . '/../models/saudacaoModel.php';

class definicoesController
{
    // Frase exigida para apagar a conta (usada no modal e conferida no usuarioController)
    public const PALAVRA_APAGAR_CONTA = 'Desaparecer como o Gato';

    public function definicoes()
    {
        $usuId = (int) ($_SESSION['usuario_id'] ?? 0);
        $model = new definicoesModel();
        $saudacao = $model->getSaudacaoConfig($usuId);

        // Devolve os dados ao index.php, que captura a view e a injeta no layout
        return [
            'saudacaoAtiva' => $saudacao['ativa'],
            'saudacaoTexto' => $saudacao['texto'],
            'saudacaoDinamica' => $model->getSaudacaoDinamica($usuId),
            'temaAtivo' => $model->getTema($usuId),
            'temasDisponiveis' => array_keys(definicoesModel::TEMAS),
            'rotulosTema' => definicoesModel::ROTULOS
        ];
    }

    // Salva a configuração de saudação personalizada via fetch (JSON)
    public function salvarSaudacao()
    {
        header('Content-Type: application/json; charset=utf-8');
        $usuId = (int) ($_SESSION['usuario_id'] ?? 0);
        if (!$usuId) {
            http_response_code(401);
            echo json_encode(['ok' => false]);
            exit;
        }

        $ativa = !empty($_POST['ativa']) && $_POST['ativa'] === '1';
        $texto = $_POST['texto'] ?? 'Bonjour';

        $model = new definicoesModel();
        $ok = $model->salvarSaudacaoConfig($usuId, $ativa, $texto);

        echo json_encode(['ok' => $ok]);
        exit;
    }

    // Liga/desliga a saudação dinâmica (fetch, POST). Ao ligar, já separa uma frase.
    public function salvarDinamica()
    {
        header('Content-Type: application/json; charset=utf-8');
        $usuId = (int) ($_SESSION['usuario_id'] ?? 0);
        if (!$usuId || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'mensagem' => 'Requisição inválida.']);
            exit;
        }

        $ativa = ($_POST['ativa'] ?? '') === '1';
        $ok = (new definicoesModel())->salvarSaudacaoDinamica($usuId, $ativa);
        unset($_SESSION['saudacao_dinamica']);

        $mensagem = '';
        if ($ok && $ativa) {
            // Religou em menos de 10 s: não chama a API, só usa o estoque do banco e avisa
            $repetido = time() - ($_SESSION['saudacao_acionada'] ?? 0) < 10;
            if (!$repetido) {
                $_SESSION['saudacao_acionada'] = time();
            }

            $saudacoes = new saudacaoModel();
            $frase = $saudacoes->usarFrase();
            if ($frase === null && !$repetido) { // estoque vazio: busca o lote agora
                $mensagem = $saudacoes->reporFrases() ?? '';
                $frase = $saudacoes->usarFrase();
            }
            if ($frase !== null) {
                $_SESSION['saudacao_dinamica'] = $frase;
                $mensagem = '';
            }
            if ($repetido) {
                $mensagem = 'A saudação dinâmica já está ativa na Home.';
            }
        }

        echo json_encode(['ok' => $ok, 'mensagem' => $mensagem]);
        exit;
    }

    // Reabastece o estoque em segundo plano, sem atrasar o login nem a Home
    public function reporSaudacoes()
    {
        header('Content-Type: application/json; charset=utf-8');
        $usuId = (int) ($_SESSION['usuario_id'] ?? 0);
        session_write_close(); // libera a sessão para as outras telas enquanto o Gemini responde

        if ($usuId && $_SERVER['REQUEST_METHOD'] === 'POST' && (new definicoesModel())->getSaudacaoDinamica($usuId)) {
            $saudacoes = new saudacaoModel();
            if ($saudacoes->precisaRepor()) {
                $saudacoes->reporFrases();
            }
        }
        echo json_encode(['ok' => true]);
        exit;
    }

    // Altera a senha do usuário logado via fetch (JSON). Aceita somente POST.
    public function salvarSenha()
    {
        header('Content-Type: application/json; charset=utf-8');

        $usuId     = (int) ($_SESSION['usuario_id'] ?? 0);
        $atual     = $_POST['senhaAtual'] ?? '';
        $nova      = $_POST['novaSenha'] ?? '';
        $confirmar = $_POST['confirmarSenha'] ?? '';

        if (!$usuId || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->responderSenha(false, 'Requisição inválida.');
        }
        if ($atual === '' || $nova === '' || $confirmar === '') {
            $this->responderSenha(false, 'Preencha os três campos.');
        }
        if (!preg_match('/^.{6,}$/us', $nova)) { // conta caracteres, inclusive acentuados
            $this->responderSenha(false, 'A nova senha deve ter no mínimo 6 caracteres.');
        }
        if ($nova !== $confirmar) {
            $this->responderSenha(false, 'A confirmação não confere com a nova senha.');
        }

        $model = new usuarioModel();
        $hash = $model->buscarSenhaPorId($usuId);

        if (!$hash || !password_verify($atual, $hash)) {
            $this->responderSenha(false, 'Senha atual incorreta.');
        }
        if ($nova === $atual) {
            $this->responderSenha(false, 'A nova senha deve ser diferente da atual.');
        }
        if (!$model->atualizarSenha($usuId, password_hash($nova, PASSWORD_DEFAULT))) {
            $this->responderSenha(false, 'Não foi possível salvar a nova senha.');
        }

        $this->responderSenha(true, 'Senha alterada com sucesso!');
    }

    // Envia a resposta JSON e encerra
    private function responderSenha($ok, $mensagem)
    {
        echo json_encode(['ok' => $ok, 'mensagem' => $mensagem]);
        exit;
    }

    // Arquivo CSS do tema do usuário logado (usado pelo index.php antes do layout)
    public static function cssAtivo()
    {
        $usuId = (int) ($_SESSION['usuario_id'] ?? 0);
        if (!$usuId) {
            return definicoesModel::TEMAS['default'];
        }
        $model = new definicoesModel();
        return definicoesModel::TEMAS[$model->getTema($usuId)];
    }

    // Modal de confirmação da troca de tema
    public function confirmarTema()
    {
        $tema = $_GET['tema'] ?? '';
        if (!isset(definicoesModel::TEMAS[$tema])) {
            $tema = 'default';
        }
        return ['tema' => $tema, 'rotulo' => definicoesModel::ROTULOS[$tema]];
    }

    // Salva o tema escolhido via fetch (JSON)
    public function salvarTema()
    {
        header('Content-Type: application/json; charset=utf-8');
        $usuId = (int) ($_SESSION['usuario_id'] ?? 0);
        $tema = $_POST['tema'] ?? '';

        if (!$usuId || !isset(definicoesModel::TEMAS[$tema])) {
            http_response_code(400);
            echo json_encode(['ok' => false]);
            exit;
        }

        $model = new definicoesModel();
        $ok = $model->salvarTema($usuId, $tema);

        echo json_encode(['ok' => $ok, 'arquivo' => definicoesModel::TEMAS[$tema]]);
        exit;
    }

    // Modal de confirmação para apagar a conta.
    // Segue o mesmo fluxo das outras telas: devolve os dados ao index.php,
    // que carrega views/definicoes/apagarConta.php (sem layout, pois a chamada vem via fetch).
    public function apagarConta()
    {
        return [
            'palavraConfirmacao' => self::PALAVRA_APAGAR_CONTA
        ];
    }

}
