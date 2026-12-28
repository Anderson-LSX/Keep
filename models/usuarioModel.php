<?php

class usuarioModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli("127.0.0.1", "root", "12345", "projeto_x", 3308);
        if ($this->conn->connect_error) {
            die("Erro de conexão: " . $this->conn->connect_error);
        }
    }

    public function buscarUsuarioPorId($id)
{
    $sql = "SELECT USU_ID, USU_NOME, USU_APELIDO, USU_IDADE FROM usuario WHERE USU_ID = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $usuario = $resultado->fetch_assoc();

    $stmt->close();
    // Remova a linha $this->conn->close(); daqui

    return $usuario;
}

// Retorna o hash da senha do usuário (ou null se não encontrar)
public function buscarSenhaPorId($id)
{
    $stmt = $this->conn->prepare("SELECT USU_SENHA FROM usuario WHERE USU_ID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $linha = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $linha['USU_SENHA'] ?? null;
}

// Grava o novo hash de senha
public function atualizarSenha($id, $senhaHash)
{
    $stmt = $this->conn->prepare("UPDATE usuario SET USU_SENHA = ? WHERE USU_ID = ?");
    $stmt->bind_param("si", $senhaHash, $id);
    $resultado = $stmt->execute();
    $stmt->close();

    return $resultado;
}

// Apaga tarefas, definições e usuário numa única transação: ou sai tudo, ou nada
public function apagarConta($id): bool
{
    // A ordem importa: as tarefas apontam para o usuário e precisam sair antes dele
    $comandos = [
        "DELETE FROM tarefas WHERE USU_ID = ?",
        "DELETE FROM USUARIO_DEFINICOES WHERE USU_ID = ?",
        "DELETE FROM usuario WHERE USU_ID = ?"
    ];

    try {
        $this->conn->begin_transaction();

        foreach ($comandos as $sql) {
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new Exception($this->conn->error);
            }
            $stmt->bind_param("i", $id);
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            $stmt->close();
        }

        return $this->conn->commit();
    } catch (Exception $e) {
        $this->conn->rollback();
        return false;
    }
}

public function atualizarUsuario($id, $nome, $apelido, $idade)
{
    // Prepara a query para atualizar o usuário pelo ID
    $sql = "UPDATE usuario SET USU_NOME = ?, USU_APELIDO = ?, USU_IDADE = ? WHERE USU_ID = ?";
    
    $stmt = $this->conn->prepare($sql);
    if (!$stmt) {
        die("Erro na preparação da query: " . $this->conn->error);
    }
    
    // Vincula os parâmetros (string, string, int, int)
    $stmt->bind_param("ssii", $nome, $apelido, $idade, $id);
    
    // Executa a query
    $resultado = $stmt->execute();
    
    // Fecha o statement para liberar recursos
    $stmt->close();
    
    // Retorna true em caso de sucesso, false em caso de falha
    return $resultado;
}



}

