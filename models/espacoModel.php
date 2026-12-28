<?php
class espacoModel {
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

    public function listarAlbuns(int $usu_id): array {
        $stmt = $this->pdo->prepare("
            SELECT
                a.*,
                COUNT(f.FOTO_ID) AS total_fotos,
                (
                    SELECT f2.FOTO_ID
                    FROM fotos f2
                    WHERE f2.ALB_ID = a.ALB_ID AND f2.USU_ID = a.USU_ID AND f2.FOTO_EXCLUIDA = 0
                    ORDER BY f2.FOTO_DATA_UPLOAD DESC, f2.FOTO_ID DESC
                    LIMIT 1
                ) AS capa_id
            FROM albuns a
            LEFT JOIN fotos f ON f.ALB_ID = a.ALB_ID AND f.USU_ID = a.USU_ID AND f.FOTO_EXCLUIDA = 0
            WHERE a.USU_ID = :usu_id
            GROUP BY a.ALB_ID
            ORDER BY a.ALB_DATA_CRIACAO DESC, a.ALB_ID DESC
        ");
        $stmt->execute([':usu_id' => $usu_id]);
        return $stmt->fetchAll();
    }

    public function buscarAlbum(int $alb_id, int $usu_id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM albuns WHERE ALB_ID = :alb_id AND USU_ID = :usu_id");
        $stmt->execute([':alb_id' => $alb_id, ':usu_id' => $usu_id]);
        $album = $stmt->fetch();
        return $album ?: null;
    }

    public function criarAlbum(int $usu_id, string $nome, string $descricao = ''): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO albuns (ALB_NOME, ALB_DESCRICAO, USU_ID)
            VALUES (:nome, :descricao, :usu_id)
        ");
        $stmt->execute([
            ':nome' => $nome,
            ':descricao' => $descricao !== '' ? $descricao : null,
            ':usu_id' => $usu_id
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function renomearAlbum(int $alb_id, int $usu_id, string $novoNome, string $novaDescricao = ''): bool {
        $stmt = $this->pdo->prepare("
            UPDATE albuns
            SET ALB_NOME = :nome, ALB_DESCRICAO = :descricao
            WHERE ALB_ID = :alb_id AND USU_ID = :usu_id
        ");
        $stmt->execute([
            ':nome' => $novoNome,
            ':descricao' => $novaDescricao !== '' ? $novaDescricao : null,
            ':alb_id' => $alb_id,
            ':usu_id' => $usu_id
        ]);
        return $stmt->rowCount() >= 0;
    }

    public function apagarAlbum(int $alb_id, int $usu_id): bool {
        $stmtFotos = $this->pdo->prepare("
            UPDATE fotos
            SET FOTO_EXCLUIDA = 1, FOTO_DATA_EXCLUSAO = NOW()
            WHERE ALB_ID = :alb_id AND USU_ID = :usu_id AND FOTO_EXCLUIDA = 0
        ");
        $stmtFotos->execute([':alb_id' => $alb_id, ':usu_id' => $usu_id]);

        $stmt = $this->pdo->prepare("DELETE FROM albuns WHERE ALB_ID = :alb_id AND USU_ID = :usu_id");
        $stmt->execute([':alb_id' => $alb_id, ':usu_id' => $usu_id]);
        return $stmt->rowCount() > 0;
    }

    public function listarFotosDoAlbum(int $alb_id, int $usu_id): array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM fotos
            WHERE ALB_ID = :alb_id AND USU_ID = :usu_id AND FOTO_EXCLUIDA = 0
            ORDER BY FOTO_DATA_UPLOAD DESC, FOTO_ID DESC
        ");
        $stmt->execute([':alb_id' => $alb_id, ':usu_id' => $usu_id]);
        return $stmt->fetchAll();
    }

    public function adicionarFoto(int $alb_id, int $usu_id, string $titulo, string $arquivo, string $dados, string $mime, int $tamanho): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO fotos (ALB_ID, USU_ID, FOTO_TITULO, FOTO_ARQUIVO, FOTO_DADOS, FOTO_MIME, FOTO_TAMANHO)
            VALUES (:alb_id, :usu_id, :titulo, :arquivo, :dados, :mime, :tamanho)
        ");
        $stmt->bindValue(':alb_id', $alb_id, PDO::PARAM_INT);
        $stmt->bindValue(':usu_id', $usu_id, PDO::PARAM_INT);
        $stmt->bindValue(':titulo', $titulo !== '' ? $titulo : null, $titulo !== '' ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':arquivo', $arquivo, PDO::PARAM_STR);
        $stmt->bindValue(':dados', $dados, PDO::PARAM_LOB);
        $stmt->bindValue(':mime', $mime, PDO::PARAM_STR);
        $stmt->bindValue(':tamanho', $tamanho, PDO::PARAM_INT);
        $stmt->execute();
        return (int) $this->pdo->lastInsertId();
    }

    public function buscarFotoBinario(int $foto_id, int $usu_id): ?array {
        $stmt = $this->pdo->prepare("
            SELECT FOTO_DADOS, FOTO_MIME, FOTO_ARQUIVO
            FROM fotos
            WHERE FOTO_ID = :id AND USU_ID = :usu_id
            LIMIT 1
        ");
        $stmt->execute([':id' => $foto_id, ':usu_id' => $usu_id]);
        $foto = $stmt->fetch();
        return $foto ?: null;
    }

    public function apagarFoto(int $foto_id, int $usu_id): ?int {
        $stmtBusca = $this->pdo->prepare("SELECT ALB_ID FROM fotos WHERE FOTO_ID = :id AND USU_ID = :usu_id AND FOTO_EXCLUIDA = 0");
        $stmtBusca->execute([':id' => $foto_id, ':usu_id' => $usu_id]);
        $row = $stmtBusca->fetch();
        if (!$row) {
            return null;
        }

        $stmt = $this->pdo->prepare("
            UPDATE fotos
            SET FOTO_EXCLUIDA = 1, FOTO_DATA_EXCLUSAO = NOW()
            WHERE FOTO_ID = :id AND USU_ID = :usu_id AND FOTO_EXCLUIDA = 0
        ");
        $stmt->execute([':id' => $foto_id, ':usu_id' => $usu_id]);
        return (int) $row['ALB_ID'];
    }
}
