<?php
require_once 'models/trituradorModel.php';

class trituradorController {
    private $model;

    public function __construct() {
        $this->model = new trituradorModel();
    }

    private function getUsuarioId(): int {
        return (int) ($_SESSION['usuario_id'] ?? 0);
    }

    public function triturador() {
        $usu_id = $this->getUsuarioId();
        $filtros = [
            'tipo'  => $_GET['tipo'] ?? '',
            'busca' => $_GET['busca'] ?? '',
            'ordem' => $_GET['ordem'] ?? 'recente',
        ];

        $itens = $this->model->listarItensExcluidos($usu_id, $filtros);

        // Mensagens de uma só exibição: lidas e removidas da sessão antes de ir para a view
        $mensagemSucesso = $_SESSION['triturador_sucesso'] ?? null;
        $mensagemErro = $_SESSION['triturador_erro'] ?? null;
        unset($_SESSION['triturador_sucesso'], $_SESSION['triturador_erro']);

        return [
            'itens' => $itens,
            'filtros' => $filtros,
            'mensagemSucesso' => $mensagemSucesso,
            'mensagemErro' => $mensagemErro,
        ];
    }

    public function restaurar() {
        $usu_id = $this->getUsuarioId();
        $id = (int) ($_POST['id'] ?? 0);
        $tipo = $_POST['tipo'] ?? '';

        $ok = false;
        if ($tipo === 'tarefa' && $id > 0) {
            $ok = $this->model->restaurarTarefa($id, $usu_id);
        } elseif ($tipo === 'foto' && $id > 0) {
            $ok = $this->model->restaurarFoto($id, $usu_id);
        }

        if ($ok) {
            $_SESSION['triturador_sucesso'] = $tipo === 'foto'
                ? 'Foto restaurada para o álbum original!'
                : 'Tarefa restaurada para Minhas Tarefas!';
        } else {
            $_SESSION['triturador_erro'] = 'Não foi possível restaurar o item.';
        }

        header('Location: index.php?controller=triturador&method=triturador');
        exit;
    }

    public function triturar() {
        $usu_id = $this->getUsuarioId();
        $id = (int) ($_POST['id'] ?? 0);
        $tipo = $_POST['tipo'] ?? '';

        $ok = false;
        if ($tipo === 'tarefa' && $id > 0) {
            $ok = $this->model->triturarTarefa($id, $usu_id);
        } elseif ($tipo === 'foto' && $id > 0) {
            $ok = $this->model->triturarFoto($id, $usu_id);
        }

        if ($ok) {
            $_SESSION['triturador_sucesso'] = 'Item triturado definitivamente.';
        } else {
            $_SESSION['triturador_erro'] = 'Não foi possível triturar o item.';
        }

        header('Location: index.php?controller=triturador&method=triturador');
        exit;
    }

    public function esvaziar() {
        $usu_id = $this->getUsuarioId();
        $this->model->esvaziarTriturador($usu_id);
        $_SESSION['triturador_sucesso'] = 'Triturador esvaziado definitivamente.';
        header('Location: index.php?controller=triturador&method=triturador');
        exit;
    }
}
