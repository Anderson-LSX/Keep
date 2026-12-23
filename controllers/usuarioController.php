<?php
require_once __DIR__ . '/../models/usuarioModel.php';
require_once __DIR__ . '/definicoesController.php';

class usuarioController {
    
    public function meuPerfil()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?controller=auth&method=login");
            exit;
        }

        $usuarioModel = new usuarioModel();

        $id = $_SESSION['usuario_id'];

        $usuario = $usuarioModel->buscarUsuarioPorId($id);

        if ($usuario) {
            $dadosParaView = [
                'id' => $usuario['USU_ID'],
                'nome' => $usuario['USU_NOME'],
                'apelido' => $usuario['USU_APELIDO'],
                'idade' => $usuario['USU_IDADE']
            ];

            // Aviso deixado pelo salvarEdicao (exibido uma única vez)
            $dadosParaView['sucesso'] = $_SESSION['sucesso_perfil'] ?? null;
            unset($_SESSION['sucesso_perfil']);

            // Devolve os dados ao index.php, que captura a view e a injeta no layout
            return $dadosParaView;
        } else {
            echo "Usuário não encontrado.";
        }
    }
    
    public function editarPerfil()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?controller=auth&method=login");
            exit;
        }

        $usuarioModel = new usuarioModel();

        $id = $_SESSION['usuario_id'];

        $usuario = $usuarioModel->buscarUsuarioPorId($id);

        if ($usuario) {
            $dadosParaView = [
                'id' => $usuario['USU_ID'],
                'nome' => $usuario['USU_NOME'],
                'apelido' => $usuario['USU_APELIDO'],
                'idade' => $usuario['USU_IDADE']
            ];

            // Se o salvamento falhou, mostra o erro e mantém o que o usuário digitou
            $dadosParaView = array_merge($dadosParaView, $_SESSION['dados_perfil'] ?? []);
            $dadosParaView['erro'] = $_SESSION['erro_perfil'] ?? null;
            unset($_SESSION['dados_perfil'], $_SESSION['erro_perfil']);

            // Devolve os dados ao index.php, que captura a view e a injeta no layout
            return $dadosParaView;
        } else {
            echo "Usuário não encontrado.";
        }
    }

    // Apaga a conta do usuário logado via fetch (JSON). Aceita somente POST.
    public function apagarContaConfirmada()
    {
        header('Content-Type: application/json; charset=utf-8');

        $usuId   = (int) ($_SESSION['usuario_id'] ?? 0);
        $palavra = trim($_POST['palavra'] ?? '');

        // A frase é conferida também aqui, pois a checagem do navegador pode ser burlada
        if (!$usuId || $_SERVER['REQUEST_METHOD'] !== 'POST'
            || $palavra !== definicoesController::PALAVRA_APAGAR_CONTA) {
            echo json_encode(['ok' => false, 'mensagem' => 'Confirmação inválida.']);
            exit;
        }

        $usuarioModel = new usuarioModel();
        if (!$usuarioModel->apagarConta($usuId)) {
            echo json_encode(['ok' => false, 'mensagem' => 'Não foi possível apagar a conta. Nada foi removido.']);
            exit;
        }

        // Encerra a sessão da conta apagada
        $_SESSION = [];
        session_destroy();

        echo json_encode(['ok' => true]);
        exit;
    }

    public function salvarEdicao()
{
    // Verifica se o usuário está logado
    if (!isset($_SESSION['usuario_id'])) {
        // Se não estiver logado, redireciona para a página de login
        header("Location: index.php?controller=auth&method=login");
        exit;
    }

    $id = $_SESSION['usuario_id'];  // ID da sessão, nunca do formulário
    $nome = trim($_POST['nome'] ?? '');
    $apelido = trim($_POST['apelido'] ?? '');
    $idade = trim($_POST['idade'] ?? '');

    // Mesmo limite do formulário, conferido também no servidor
    $idadeValida = filter_var($idade, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]);

    $erro = null;
    if ($nome === '') {
        $erro = 'Nome é obrigatório.';
    } elseif ($idadeValida === false) {
        $erro = 'A idade deve ser um número entre 1 e 120.';
    } else {
        try {
            $usuarioModel = new usuarioModel();
            if (!$usuarioModel->atualizarUsuario($id, $nome, $apelido, $idadeValida)) {
                $erro = 'Erro ao atualizar os dados.';
            }
        } catch (mysqli_sql_exception $e) {
            $erro = 'Erro ao atualizar os dados.';
        }
    }

    if ($erro) {
        $_SESSION['erro_perfil'] = $erro;
        $_SESSION['dados_perfil'] = ['nome' => $nome, 'apelido' => $apelido, 'idade' => $idade];
        header("Location: index.php?controller=usuario&method=editarPerfil");
        exit;
    }

    $_SESSION['sucesso_perfil'] = 'Dados atualizados com sucesso!';
    header("Location: index.php?controller=usuario&method=meuPerfil");
    exit;
    }
}
