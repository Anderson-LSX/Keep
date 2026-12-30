<?php
require_once 'models/espacoModel.php';

class espacoController {
    private $model;

    public function __construct() {
        $this->model = new espacoModel();
    }

    private function getUsuarioId(): int {
        return (int) ($_SESSION['usuario_id'] ?? 0);
    }

    public function espaco() {
        $usu_id = $this->getUsuarioId();
        $albuns = $this->model->listarAlbuns($usu_id);

        $albumSelecionado = null;
        $fotos = [];
        $albId = (int) ($_GET['album'] ?? 0);
        if ($albId > 0) {
            $albumSelecionado = $this->model->buscarAlbum($albId, $usu_id);
            if ($albumSelecionado) {
                $fotos = $this->model->listarFotosDoAlbum($albId, $usu_id);
            }
        }

        // Mensagens de uma só exibição: lidas e removidas da sessão antes de ir para a view
        $mensagemSucesso = $_SESSION['espaco_sucesso'] ?? null;
        $mensagemErro = $_SESSION['espaco_erro'] ?? null;
        unset($_SESSION['espaco_sucesso'], $_SESSION['espaco_erro']);

        return [
            'albuns' => $albuns,
            'albumSelecionado' => $albumSelecionado,
            'fotos' => $fotos,
            'mensagemSucesso' => $mensagemSucesso,
            'mensagemErro' => $mensagemErro,
        ];
    }

    public function criarAlbum() {
        $usu_id = $this->getUsuarioId();
        $nome = trim($_POST['nome'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');

        if ($nome === '') {
            $_SESSION['espaco_erro'] = 'Informe um nome para o álbum.';
            header('Location: index.php?controller=espaco&method=espaco');
            exit;
        }

        $novoId = $this->model->criarAlbum($usu_id, $nome, $descricao);
        $_SESSION['espaco_sucesso'] = 'Álbum criado com sucesso!';
        header('Location: index.php?controller=espaco&method=espaco&album=' . $novoId);
        exit;
    }

    public function renomearAlbum() {
        $usu_id = $this->getUsuarioId();
        $albId = (int) ($_POST['alb_id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');

        if ($albId <= 0 || $nome === '') {
            $_SESSION['espaco_erro'] = 'Dados inválidos para renomear o álbum.';
            header('Location: index.php?controller=espaco&method=espaco');
            exit;
        }

        $this->model->renomearAlbum($albId, $usu_id, $nome, $descricao);
        $_SESSION['espaco_sucesso'] = 'Álbum atualizado com sucesso!';
        header('Location: index.php?controller=espaco&method=espaco&album=' . $albId);
        exit;
    }

    public function apagarAlbum() {
        $usu_id = $this->getUsuarioId();
        $albId = (int) ($_POST['alb_id'] ?? 0);

        if ($albId > 0 && $this->model->apagarAlbum($albId, $usu_id)) {
            $_SESSION['espaco_sucesso'] = 'Álbum apagado. As fotos foram movidas para o Triturador de Papel.';
        } else {
            $_SESSION['espaco_erro'] = 'Não foi possível apagar o álbum.';
        }

        header('Location: index.php?controller=espaco&method=espaco');
        exit;
    }

    public function uploadFoto() {
        $usu_id = $this->getUsuarioId();
        $albId = (int) ($_POST['alb_id'] ?? 0);
        $tituloBase = trim($_POST['titulo'] ?? '');

        $album = $this->model->buscarAlbum($albId, $usu_id);
        if (!$album) {
            $_SESSION['espaco_erro'] = 'Álbum não encontrado.';
            header('Location: index.php?controller=espaco&method=espaco');
            exit;
        }

        if (empty($_FILES['fotos']['name'][0])) {
            $_SESSION['espaco_erro'] = 'Selecione pelo menos uma imagem para enviar.';
            header('Location: index.php?controller=espaco&method=espaco&album=' . $albId);
            exit;
        }

        $extPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $mimesPermitidos = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp'
        ];
        $enviadas = 0;
        $total = count($_FILES['fotos']['name']);

        for ($i = 0; $i < $total; $i++) {
            if ($_FILES['fotos']['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            $nomeOriginal = $_FILES['fotos']['name'][$i];
            $ext = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
            if (!in_array($ext, $extPermitidas, true)) {
                continue;
            }

            $dadosBinarios = file_get_contents($_FILES['fotos']['tmp_name'][$i]);
            if ($dadosBinarios === false) {
                continue;
            }

            $mime = $mimesPermitidos[$ext] ?? 'application/octet-stream';
            $tituloFoto = $tituloBase !== ''
                ? ($total > 1 ? "$tituloBase (" . ($i + 1) . ")" : $tituloBase)
                : pathinfo($nomeOriginal, PATHINFO_FILENAME);

            $this->model->adicionarFoto(
                $albId,
                $usu_id,
                $tituloFoto,
                $nomeOriginal,
                $dadosBinarios,
                $mime,
                (int) $_FILES['fotos']['size'][$i]
            );
            $enviadas++;
        }

        if ($enviadas > 0) {
            $_SESSION['espaco_sucesso'] = "$enviadas foto(s) enviada(s) para o álbum!";
        } else {
            $_SESSION['espaco_erro'] = 'Nenhuma imagem válida foi enviada (formatos: JPG, PNG, GIF, WEBP).';
        }

        header('Location: index.php?controller=espaco&method=espaco&album=' . $albId);
        exit;
    }

    public function verFoto() {
        $usu_id = $this->getUsuarioId();
        $fotoId = (int) ($_GET['id'] ?? 0);
        $foto = $this->model->buscarFotoBinario($fotoId, $usu_id);

        if (!$foto || empty($foto['FOTO_DADOS'])) {
            http_response_code(404);
            exit;
        }

        header('Content-Type: ' . ($foto['FOTO_MIME'] ?: 'image/jpeg'));
        header('Cache-Control: private, max-age=3600');
        echo $foto['FOTO_DADOS'];
        exit;
    }

    public function apagarFoto() {
        $usu_id = $this->getUsuarioId();
        $fotoId = (int) ($_POST['foto_id'] ?? 0);

        $albId = $this->model->apagarFoto($fotoId, $usu_id);
        if ($albId !== null) {
            $_SESSION['espaco_sucesso'] = 'Foto movida para o Triturador de Papel.';
            header('Location: index.php?controller=espaco&method=espaco&album=' . $albId);
        } else {
            $_SESSION['espaco_erro'] = 'Não foi possível excluir a foto.';
            header('Location: index.php?controller=espaco&method=espaco');
        }
        exit;
    }
}
