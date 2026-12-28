<?php

class definicoesModel {

    // Temas disponíveis: chave do dropdown => arquivo em public/css/
    public const TEMAS = [
        'default'    => 'style.css',
        'meia-noite' => 'style2.css',
        'navy-smoke' => 'style3.css',
        'win-98'     => 'style4.css',
        'indigo-steel' => 'style5.css',
        'clear'      => 'style6.css'
    ];

    // Nomes exibidos na tela (inclui os temas ainda sem CSS)
    public const ROTULOS = [
        'default'    => 'Default',
        'indigo-steel' => 'Indigo Steel',
        'clear'      => 'Clear',
        'meia-noite' => 'Meia-Noite',
        'navy-smoke' => 'Navy Smoke',
        'win-98'     => 'Win-98'
    ];

    private $host = "127.0.0.1";
    private $usuario = "root";
    private $senha = "12345";
    private $banco = "projeto_x";
    private $porta = 3308;

    private function conectar() {
        $conn = new mysqli($this->host, $this->usuario, $this->senha, $this->banco, $this->porta);
        if ($conn->connect_error) {
            die("Erro na conexão: " . $conn->connect_error);
        }
        $conn->set_charset("utf8mb4");
        $this->garantirTabela($conn);
        return $conn;
    }

    private function garantirTabela($conn) {
        $sql = "CREATE TABLE IF NOT EXISTS USUARIO_DEFINICOES (
                    USU_ID INT NOT NULL PRIMARY KEY,
                    SAUDACAO_PERSONALIZADA_ATIVA TINYINT(1) NOT NULL DEFAULT 0,
                    SAUDACAO_PERSONALIZADA VARCHAR(100) NOT NULL DEFAULT 'Bonjour'
                )";
        $conn->query($sql);

        // Acrescenta a coluna TEMA em tabelas criadas antes desta funcionalidade
        $coluna = $conn->query("SHOW COLUMNS FROM USUARIO_DEFINICOES LIKE 'TEMA'");
        if ($coluna && $coluna->num_rows === 0) {
            $conn->query("ALTER TABLE USUARIO_DEFINICOES ADD TEMA VARCHAR(20) NOT NULL DEFAULT 'default'");
        }

        // Saudação dinâmica: nasce desligada
        $coluna = $conn->query("SHOW COLUMNS FROM USUARIO_DEFINICOES LIKE 'SAUDACAO_DINAMICA_ATIVA'");
        if ($coluna && $coluna->num_rows === 0) {
            $conn->query("ALTER TABLE USUARIO_DEFINICOES ADD SAUDACAO_DINAMICA_ATIVA TINYINT(1) NOT NULL DEFAULT 0");
        }
    }

    public function getSaudacaoDinamica($usuId) {
        $conn = $this->conectar();
        $stmt = $conn->prepare("SELECT SAUDACAO_DINAMICA_ATIVA FROM USUARIO_DEFINICOES WHERE USU_ID = ?");
        $stmt->bind_param("i", $usuId);
        $stmt->execute();
        $stmt->bind_result($ativa);
        $resultado = $stmt->fetch() && (bool) $ativa;
        $stmt->close();
        $conn->close();
        return $resultado;
    }

    // Ligar a dinâmica desliga a personalizada: só uma vale por vez
    public function salvarSaudacaoDinamica($usuId, $ativa) {
        $ativaInt = $ativa ? 1 : 0;
        $conn = $this->conectar();
        $stmt = $conn->prepare(
            "INSERT INTO USUARIO_DEFINICOES (USU_ID, SAUDACAO_DINAMICA_ATIVA)
             VALUES (?, ?)
             ON DUPLICATE KEY UPDATE
                SAUDACAO_DINAMICA_ATIVA = VALUES(SAUDACAO_DINAMICA_ATIVA),
                SAUDACAO_PERSONALIZADA_ATIVA = IF(VALUES(SAUDACAO_DINAMICA_ATIVA) = 1, 0, SAUDACAO_PERSONALIZADA_ATIVA)"
        );
        $stmt->bind_param("ii", $usuId, $ativaInt);
        $ok = $stmt->execute();
        $stmt->close();
        $conn->close();
        return $ok;
    }

    public function getTema($usuId) {
        $conn = $this->conectar();
        $stmt = $conn->prepare("SELECT TEMA FROM USUARIO_DEFINICOES WHERE USU_ID = ?");
        $stmt->bind_param("i", $usuId);
        $stmt->execute();
        $stmt->bind_result($tema);
        $resultado = ($stmt->fetch() && isset(self::TEMAS[$tema])) ? $tema : 'default';
        $stmt->close();
        $conn->close();
        return $resultado;
    }

    public function salvarTema($usuId, $tema) {
        if (!isset(self::TEMAS[$tema])) {
            return false;
        }

        $conn = $this->conectar();
        $stmt = $conn->prepare(
            "INSERT INTO USUARIO_DEFINICOES (USU_ID, TEMA)
             VALUES (?, ?)
             ON DUPLICATE KEY UPDATE TEMA = VALUES(TEMA)"
        );
        $stmt->bind_param("is", $usuId, $tema);
        $ok = $stmt->execute();
        $stmt->close();
        $conn->close();
        return $ok;
    }

    public function getSaudacaoConfig($usuId) {
        $conn = $this->conectar();
        $stmt = $conn->prepare("SELECT SAUDACAO_PERSONALIZADA_ATIVA, SAUDACAO_PERSONALIZADA FROM USUARIO_DEFINICOES WHERE USU_ID = ?");
        $stmt->bind_param("i", $usuId);
        $stmt->execute();
        $stmt->bind_result($ativa, $texto);

        $config = [
            'ativa' => false,
            'texto' => 'Bonjour'
        ];

        if ($stmt->fetch()) {
            $config['ativa'] = (bool) $ativa;
            $config['texto'] = ($texto !== null && trim($texto) !== '') ? $texto : 'Bonjour';
        }

        $stmt->close();
        $conn->close();
        return $config;
    }

    public function salvarSaudacaoConfig($usuId, $ativa, $texto) {
        $textoLimpo = trim($texto);
        if ($textoLimpo === '') {
            $textoLimpo = 'Bonjour';
        }
        $ativaInt = $ativa ? 1 : 0;

        $conn = $this->conectar();
        $stmt = $conn->prepare(
            "INSERT INTO USUARIO_DEFINICOES (USU_ID, SAUDACAO_PERSONALIZADA_ATIVA, SAUDACAO_PERSONALIZADA)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE
                SAUDACAO_PERSONALIZADA_ATIVA = VALUES(SAUDACAO_PERSONALIZADA_ATIVA),
                SAUDACAO_PERSONALIZADA = VALUES(SAUDACAO_PERSONALIZADA),
                SAUDACAO_DINAMICA_ATIVA = IF(VALUES(SAUDACAO_PERSONALIZADA_ATIVA) = 1, 0, SAUDACAO_DINAMICA_ATIVA)"
        );
        $stmt->bind_param("iis", $usuId, $ativaInt, $textoLimpo);
        $ok = $stmt->execute();
        $stmt->close();
        $conn->close();
        return $ok;
    }

    public function getSaudacaoParaHome($usuId) {
        $config = $this->getSaudacaoConfig($usuId);
        if ($config['ativa'] && trim($config['texto']) !== '') {
            return $config['texto'];
        }
        return 'Bonjour';
    }
}
