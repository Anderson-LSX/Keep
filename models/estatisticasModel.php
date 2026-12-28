<?php
class estatisticasModel {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("127.0.0.1", "root", "12345", "projeto_x", 3308);
        if ($this->conn->connect_error) {
            die("Erro de conexão: " . $this->conn->connect_error);
        }
    }

    // Todos os totais da tela em uma única consulta, somente das tarefas do usuário
    public function obterTotais(int $usuId): array {
        $stmt = $this->conn->prepare("
            SELECT
                COUNT(*) AS total,
                DATEDIFF(NOW(), MIN(TASK_DATAINICIO)) AS dias_uso,
                SUM(TASK_STATUS = 'concluída') AS concluidas,
                SUM(TASK_STATUS = 'atrasada') AS vencidas,
                SUM(TASK_STATUS = 'pendente') AS pendentes,
                SUM(TASK_PRIORIDADE = 'baixa') AS baixa,
                SUM(TASK_PRIORIDADE = 'média') AS media,
                SUM(TASK_PRIORIDADE = 'alta') AS alta,
                SUM(TASK_PRIORIDADE = 'alta' AND TASK_STATUS = 'pendente') AS alta_pendentes,
                SUM(DATE_FORMAT(TASK_DATAINICIO, '%Y-%m') = DATE_FORMAT(NOW(), '%Y-%m')) AS criadas_mes,
                SUM(TASK_STATUS = 'concluída'
                    AND DATE_FORMAT(TASK_DATAREALIZACAO, '%Y-%m') = DATE_FORMAT(NOW(), '%Y-%m')) AS concluidas_mes,
                AVG(CASE WHEN TASK_STATUS = 'concluída'
                    THEN TIMESTAMPDIFF(SECOND, TASK_DATAINICIO, TASK_DATAREALIZACAO) END) / 86400 AS media_dias,
                SUM(TASK_DATAREALIZACAO IS NULL AND TASK_DATAFIM < NOW()
                    AND TASK_STATUS <> 'cancelada') AS sem_realizacao_vencidas,
                SUM(TASK_DATAINICIO >= NOW() - INTERVAL 30 DAY) AS criadas_30dias
            FROM tarefas
            WHERE USU_ID = ?
        ");
        $stmt->bind_param("i", $usuId);
        $stmt->execute();
        $linha = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $linha ?: [];
    }
}
