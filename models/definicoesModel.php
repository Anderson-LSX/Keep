<?php

class definicoesModel {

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
                SAUDACAO_PERSONALIZADA = VALUES(SAUDACAO_PERSONALIZADA)"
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
