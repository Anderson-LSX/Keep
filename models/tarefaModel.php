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
    // Colunas permitidas na ordenação (o valor vindo da URL nunca entra direto no SQL)
    private const ORDENACAO = [
        'titulo'     => 'TASK_TITULO',
        'tipo'       => 'TASK_TIPOTAREFA',
        'vencimento' => 'TASK_DATAFIM',
        'prioridade' => "FIELD(TASK_PRIORIDADE, 'baixa', 'média', 'alta')",
        'status'     => 'CAST(TASK_STATUS AS CHAR)',   // ordem alfabética, não a ordem do ENUM
        'inicio'     => 'TASK_DATAINICIO',
        'realizacao' => 'TASK_DATAREALIZACAO'
    ];

    // Monta o WHERE usado pela contagem e pela listagem
    private function montarFiltro(int $usu_id, array $filtros): array {
        $where = ['USU_ID = :usu_id', 'TASK_EXCLUIDA = 0'];
        $params = [':usu_id' => $usu_id];

        foreach (['status' => 'TASK_STATUS', 'prioridade' => 'TASK_PRIORIDADE', 'tipo' => 'TASK_TIPOTAREFA'] as $chave => $coluna) {
            if (($filtros[$chave] ?? '') !== '') {
                $where[] = "$coluna = :$chave";
                $params[":$chave"] = $filtros[$chave];
            }
        }

        if (($filtros['busca'] ?? '') !== '') {
            // % e _ digitados são procurados como texto comum
            $termo = '%' . addcslashes($filtros['busca'], '%_\\') . '%';
            $where[] = '(TASK_TITULO LIKE :busca1 OR TASK_TIPOTAREFA LIKE :busca2 OR TASK_DESCRICAO LIKE :busca3)';
            $params += [':busca1' => $termo, ':busca2' => $termo, ':busca3' => $termo];
        }

        return [implode(' AND ', $where), $params];
    }

    public function contarTarefasPorUsuario(int $usu_id, array $filtros = []): int {
        try {
            [$where, $params] = $this->montarFiltro($usu_id, $filtros);
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM TAREFAS WHERE $where");
            $stmt->execute($params);
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }

    public function listarTarefasPaginadas(int $usu_id, int $limite, int $offset, array $filtros = [], string $ordem = 'vencimento', string $direcao = 'asc'): array {
        try {
            [$where, $params] = $this->montarFiltro($usu_id, $filtros);
            $coluna = self::ORDENACAO[$ordem] ?? 'TASK_DATAFIM';
            $sentido = $direcao === 'desc' ? 'DESC' : 'ASC';

            $stmt = $this->pdo->prepare("
                SELECT
                    TASK_ID,
                    TASK_TITULO,
                    TASK_TIPOTAREFA,
                    TASK_DATAFIM,
                    TASK_PRIORIDADE,
                    TASK_STATUS
                FROM TAREFAS
                WHERE $where
                ORDER BY $coluna $sentido, TASK_ID ASC
                LIMIT :limite OFFSET :offset
            ");
            foreach ($params as $nome => $valor) {
                $stmt->bindValue($nome, $valor);
            }
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Tipos já usados pelo usuário, para o filtro
    public function listarTiposPorUsuario(int $usu_id): array {
        try {
            $stmt = $this->pdo->prepare("SELECT DISTINCT TASK_TIPOTAREFA FROM TAREFAS WHERE USU_ID = :usu_id AND TASK_EXCLUIDA = 0 ORDER BY TASK_TIPOTAREFA");
            $stmt->execute([':usu_id' => $usu_id]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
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

// Atualiza somente o status (board). A data de realização segue a mesma regra de atualizarTarefa()
public function atualizarStatus(int $task_id, int $usu_id, string $status): array {
    try {
        $concluida = $status === 'CONCLUÍDA';
        $dataRealizacao = $concluida ? 'COALESCE(TASK_DATAREALIZACAO, :agora)' : 'NULL';

        // Guarda os valores atuais para desfazer caso o banco não aceite o novo status
        $anterior = $this->pdo->prepare("SELECT TASK_STATUS, TASK_DATAREALIZACAO FROM TAREFAS WHERE TASK_ID = :task_id AND USU_ID = :usu_id");
        $anterior->execute([':task_id' => $task_id, ':usu_id' => $usu_id]);
        $antes = $anterior->fetch(PDO::FETCH_ASSOC);

        $stmt = $this->pdo->prepare("
            UPDATE TAREFAS
            SET TASK_STATUS = :status, TASK_DATAREALIZACAO = $dataRealizacao
            WHERE TASK_ID = :task_id AND USU_ID = :usu_id AND TASK_EXCLUIDA = 0
        ");

        $parametros = [':status' => $status, ':task_id' => $task_id, ':usu_id' => $usu_id];
        if ($concluida) {
            $parametros[':agora'] = (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d H:i:s');
        }

        $stmt->execute($parametros);

        // Confere o que ficou gravado: o banco pode aceitar o UPDATE e guardar outro valor
        $conferir = $this->pdo->prepare("SELECT TASK_STATUS FROM TAREFAS WHERE TASK_ID = :task_id AND USU_ID = :usu_id");
        $conferir->execute([':task_id' => $task_id, ':usu_id' => $usu_id]);
        $gravado = (string) $conferir->fetchColumn();

        // Compara sem diferenciar maiúsculas nem acento ('concluida' e 'CONCLUÍDA' são o mesmo status)
        $normalizar = function ($valor) { return strtoupper(strtr($valor, ['í' => 'i', 'Í' => 'I'])); };
        if ($normalizar($gravado) !== $normalizar($status)) {
            if ($antes) {
                $desfazer = $this->pdo->prepare("UPDATE TAREFAS SET TASK_STATUS = :status, TASK_DATAREALIZACAO = :data WHERE TASK_ID = :task_id AND USU_ID = :usu_id");
                $desfazer->execute([':status' => $antes['TASK_STATUS'], ':data' => $antes['TASK_DATAREALIZACAO'], ':task_id' => $task_id, ':usu_id' => $usu_id]);
            }
            return ['sucesso' => false, 'erro' => "O banco guardou '$gravado' em vez de '$status'."];
        }
        return ['sucesso' => true];
    } catch (PDOException $e) {
        return ['sucesso' => false, 'erro' => 'Erro no banco: ' . $e->getMessage()];
    }
}

public function apagarTarefa($taskId, $usu_id): array {
    try {
        $sql = "UPDATE TAREFAS SET TASK_EXCLUIDA = 1, TASK_DATA_EXCLUSAO = NOW() WHERE TASK_ID = :task_id AND USU_ID = :usu_id AND TASK_EXCLUIDA = 0";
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
