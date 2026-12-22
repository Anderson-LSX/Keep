<?php
class tarefaModel {
    private $pdo;

    public function __construct() {
        $this->conectarBanco();
    }

    // Conecta ao banco MySQL usando PDO com configurações corretas e tratamento de exceção
    private function conectarBanco() {
        try {
            $this->pdo = new PDO(
                'mysql:host=127.0.0.1;port=3308;dbname=projeto_x',
                'root',
                '12345',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // Lança exceções em erros SQL
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC   // Retorna arrays associativos nas consultas
                ]
            );
        } catch (PDOException $e) {
            die("Erro de conexão: " . $e->getMessage());             // Finaliza a execução se não conectar
        }
    }

    // Insere nova tarefa no banco com os dados recebidos do controller
    public function criarTarefa(array $dados): array {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO TAREFAS (
                    TASK_TITULO,
                    TASK_DESCRICAO,
                    TASK_TIPOTAREFA,
                    TASK_PRIORIDADE,
                    TASK_DATAFIM,
                    USU_ID
                ) VALUES (
                    :titulo,
                    :descricao,
                    :tipotarefa,
                    :prioridade,
                    :datafim,
                    :usu_id
                )
            ");

            // Executa a query com os dados passados
            $stmt->execute([
                ':titulo'      => $dados['titulo'],
                ':descricao'   => $dados['descricao'] ?? null,
                ':tipotarefa'  => $dados['tipotarefa'],
                ':prioridade'  => $dados['prioridade'] ?? 'média', // padrão em minúsculo para casar com a view
                ':datafim'     => $dados['datafim'] ?? null,
                ':usu_id'      => $dados['usu_id']
            ]);

            // Retorna sucesso com o ID da tarefa criada
            return [
                'sucesso' => true,
                'id' => $this->pdo->lastInsertId()
            ];
        } catch (PDOException $e) {
            // Em caso de erro retorna array com sucesso=false e mensagem de erro
            return [
                'sucesso' => false,
                'erro' => "Erro ao criar tarefa: " . $e->getMessage()
            ];
        }
    }

    /**
     * Conta o total de tarefas de um usuário para cálculo de paginação.
     */
    public function contarTarefasPorUsuario(int $usu_id): int {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM TAREFAS WHERE USU_ID = :usu_id");
            $stmt->bindValue(':usu_id', $usu_id, PDO::PARAM_INT);
            $stmt->execute();
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }

    /**
     * Lista tarefas do usuário com paginação (LIMIT e OFFSET).
     */
    public function listarTarefasPaginadas(int $usu_id, int $limite, int $offset): array {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    TASK_ID,
                    TASK_TITULO,
                    TASK_TIPOTAREFA,
                    TASK_DATAFIM,
                    TASK_PRIORIDADE,
                    TASK_STATUS
                FROM TAREFAS
                WHERE USU_ID = :usu_id
                ORDER BY TASK_DATAFIM ASC
                LIMIT :limite OFFSET :offset
            ");
            $stmt->bindValue(':usu_id', $usu_id, PDO::PARAM_INT);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Busca uma tarefa pelo ID e pelo ID do usuário.
     * Garante que o usuário só acesse suas próprias tarefas.
     *
     * @param int $taskId ID da tarefa
     * @param int $usuarioId ID do usuário logado
     * @return array|null Retorna os dados da tarefa ou null se não encontrar
     */
   public function buscarTarefaPorIdEUsuario($taskId, $usuarioId) {
    try {
        $stmt = $this->pdo->prepare("
            SELECT * FROM TAREFAS 
            WHERE TASK_ID = :taskId AND USU_ID = :usuarioId
            LIMIT 1
        ");
        $stmt->execute([
            ':taskId' => $taskId,
            ':usuarioId' => $usuarioId
        ]);

        // Busca o resultado como array associativo para facilitar o uso na view
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;

    } catch (PDOException $e) {
        // Aqui pode registrar o erro num log se desejar
        return null;
    }
}

public function atualizarTarefa(array $dados): array {
    try {
        // Concluída: grava a data de realização (mantém a primeira, se já existir).
        // Qualquer outro status: limpa a data, pois a tarefa não está mais realizada.
        $concluida = $dados['status'] === 'CONCLUÍDA';
        $dataRealizacao = $concluida ? 'COALESCE(TASK_DATAREALIZACAO, :agora)' : 'NULL';

        // Prepara o SQL para atualizar os campos da tarefa
        $sql = "
            UPDATE TAREFAS
            SET 
                TASK_TITULO     = :titulo,
                TASK_TIPOTAREFA = :tipotarefa,
                TASK_PRIORIDADE = :prioridade,
                TASK_DATAFIM    = :datafim,
                TASK_DESCRICAO  = :descricao,
                TASK_STATUS     = :status,
                TASK_DATAREALIZACAO = $dataRealizacao
            WHERE TASK_ID = :task_id AND USU_ID = :usu_id
        ";

        $stmt = $this->pdo->prepare($sql);

        // Executa a atualização com os dados fornecidos
        $parametros = [
            ':titulo'     => $dados['titulo'],
            ':tipotarefa' => $dados['tipotarefa'],
            ':prioridade' => $dados['prioridade'],
            ':datafim'    => $dados['datafim'],
            ':descricao'  => $dados['descricao'],
            ':status'     => $dados['status'],
            ':task_id'    => $dados['task_id'],
            ':usu_id'     => $dados['usu_id']
        ];

        // :agora só existe no SQL quando a tarefa é concluída (horário de São Paulo)
        if ($concluida) {
            $parametros[':agora'] = (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d H:i:s');
        }

        $stmt->execute($parametros);

        // Zero linhas alteradas não é erro (salvar sem mudar nada).
        // A existência e o dono da tarefa já foram conferidos no controller.
        return ['sucesso' => true];

    } catch (PDOException $e) {
        return ['sucesso' => false, 'erro' => 'Erro ao atualizar tarefa: ' . $e->getMessage()];
    }
}

public function apagarTarefa($taskId, $usu_id): array {
    try {
        $sql = "DELETE FROM TAREFAS WHERE TASK_ID = :task_id AND USU_ID = :usu_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':task_id', $taskId, PDO::PARAM_INT);
        $stmt->bindParam(':usu_id', $usu_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return ['sucesso' => true];
        } else {
            return ['sucesso' => false, 'erro' => 'Tarefa não encontrada ou não pertence ao usuário.'];
        }
    } catch (PDOException $e) {
        return ['sucesso' => false, 'erro' => 'Erro ao apagar tarefa: ' . $e->getMessage()];
    }
}

}
