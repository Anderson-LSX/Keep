<?php
class trituradorModel {
    private $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO(
                'mysql:host=127.0.0.1;port=3308;dbname=projeto_x;charset=utf8mb4',
                'root',
                '12345',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
        }
    }

    public function listarItensExcluidos(int $usu_id, array $filtros = []): array {
        $tipo = $filtros['tipo'] ?? '';
        $busca = trim($filtros['busca'] ?? '');
        $ordem = $filtros['ordem'] ?? 'recente';

        $itens = [];

        if ($tipo === '' || $tipo === 'tarefa') {
            $sqlTarefas = "
                SELECT
                    TASK_ID AS id,
                    'tarefa' AS tipo_item,
                    TASK_TITULO AS titulo,
                    TASK_DESCRICAO AS descricao,
                    TASK_TIPOTAREFA AS subtitulo,
                    TASK_PRIORIDADE AS extra1,
                    TASK_STATUS AS extra2,
                    NULL AS arquivo,
                    TASK_DATA_EXCLUSAO AS data_exclusao
                FROM tarefas
                WHERE USU_ID = :usu_id AND TASK_EXCLUIDA = 1
            ";
            $params = [':usu_id' => $usu_id];
            if ($busca !== '') {
                $termo = '%' . addcslashes($busca, '%_\\') . '%';
                $sqlTarefas .= " AND (TASK_TITULO LIKE :b1 OR TASK_DESCRICAO LIKE :b2 OR TASK_TIPOTAREFA LIKE :b3)";
                $params[':b1'] = $termo;
                $params[':b2'] = $termo;
                $params[':b3'] = $termo;
            }
            $stmt = $this->pdo->prepare($sqlTarefas);
            $stmt->execute($params);
            $itens = array_merge($itens, $stmt->fetchAll());
        }

        if ($tipo === '' || $tipo === 'foto') {
            $sqlFotos = "
                SELECT
                    f.FOTO_ID AS id,
                    'foto' AS tipo_item,
                    COALESCE(NULLIF(f.FOTO_TITULO, ''), f.FOTO_ARQUIVO) AS titulo,
                    CONCAT('Álbum: ', COALESCE(a.ALB_NOME, 'Sem álbum')) AS descricao,
                    COALESCE(a.ALB_NOME, 'Sem álbum') AS subtitulo,
                    NULL AS extra1,
                    NULL AS extra2,
                    f.FOTO_ARQUIVO AS arquivo,
                    f.FOTO_DATA_EXCLUSAO AS data_exclusao
                FROM fotos f
                LEFT JOIN albuns a ON a.ALB_ID = f.ALB_ID
                WHERE f.USU_ID = :usu_id AND f.FOTO_EXCLUIDA = 1
            ";
            $params = [':usu_id' => $usu_id];
            if ($busca !== '') {
                $termo = '%' . addcslashes($busca, '%_\\') . '%';
                $sqlFotos .= " AND (f.FOTO_TITULO LIKE :b1 OR f.FOTO_ARQUIVO LIKE :b2 OR a.ALB_NOME LIKE :b3)";
                $params[':b1'] = $termo;
                $params[':b2'] = $termo;
                $params[':b3'] = $termo;
            }
            $stmt = $this->pdo->prepare($sqlFotos);
            $stmt->execute($params);
            $itens = array_merge($itens, $stmt->fetchAll());
        }

        usort($itens, function ($a, $b) use ($ordem) {
            if ($ordem === 'nome') {
                return strcasecmp($a['titulo'] ?? '', $b['titulo'] ?? '');
            }
            $ta = strtotime($a['data_exclusao'] ?? '1970-01-01');
            $tb = strtotime($b['data_exclusao'] ?? '1970-01-01');
            if ($ordem === 'antigo') {
                return $ta <=> $tb;
            }
            return $tb <=> $ta;
        });

        return $itens;
    }

    public function restaurarTarefa(int $task_id, int $usu_id): bool {
        $stmt = $this->pdo->prepare("
            UPDATE tarefas
            SET TASK_EXCLUIDA = 0, TASK_DATA_EXCLUSAO = NULL
            WHERE TASK_ID = :id AND USU_ID = :usu_id AND TASK_EXCLUIDA = 1
        ");
        $stmt->execute([':id' => $task_id, ':usu_id' => $usu_id]);
        return $stmt->rowCount() > 0;
    }

    public function triturarTarefa(int $task_id, int $usu_id): bool {
        $stmt = $this->pdo->prepare("
            DELETE FROM tarefas
            WHERE TASK_ID = :id AND USU_ID = :usu_id AND TASK_EXCLUIDA = 1
        ");
        $stmt->execute([':id' => $task_id, ':usu_id' => $usu_id]);
        return $stmt->rowCount() > 0;
    }

    public function restaurarFoto(int $foto_id, int $usu_id): bool {
        $stmt = $this->pdo->prepare("
            UPDATE fotos
            SET FOTO_EXCLUIDA = 0, FOTO_DATA_EXCLUSAO = NULL
            WHERE FOTO_ID = :id AND USU_ID = :usu_id AND FOTO_EXCLUIDA = 1
        ");
        $stmt->execute([':id' => $foto_id, ':usu_id' => $usu_id]);
        return $stmt->rowCount() > 0;
    }

    public function triturarFoto(int $foto_id, int $usu_id): bool {
        $del = $this->pdo->prepare("
            DELETE FROM fotos
            WHERE FOTO_ID = :id AND USU_ID = :usu_id AND FOTO_EXCLUIDA = 1
        ");
        $del->execute([':id' => $foto_id, ':usu_id' => $usu_id]);
        return $del->rowCount() > 0;
    }

    public function esvaziarTriturador(int $usu_id): void {
        $this->pdo->prepare("DELETE FROM fotos WHERE USU_ID = :usu_id AND FOTO_EXCLUIDA = 1")->execute([':usu_id' => $usu_id]);
        $this->pdo->prepare("DELETE FROM tarefas WHERE USU_ID = :usu_id AND TASK_EXCLUIDA = 1")->execute([':usu_id' => $usu_id]);
    }
}
