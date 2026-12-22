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

    // Obtém os dados enviados via POST, utilizando trim para limpar espaços extras
    $id = $_SESSION['usuario_id'];  // ID do usuário da sessão, para garantir segurança
    $nome = trim($_POST['nome'] ?? '');
    $apelido = trim($_POST['apelido'] ?? '');
    $idade = intval($_POST['idade'] ?? 0);

    // Validações simples: nome não pode estar vazio e idade deve ser maior que zero
    if ($nome === '' || $idade <= 0) {
        // Aqui você pode implementar redirecionamento com mensagem de erro, por enquanto exibe erro simples
        echo "Nome é obrigatório e idade deve ser maior que zero.";
        exit;
    }

    $usuarioModel = new usuarioModel();

    // Chama o método para atualizar o usuário no banco de dados
    $sucesso = $usuarioModel->atualizarUsuario($id, $nome, $apelido, $idade);

    if ($sucesso) {
        // Se atualização foi bem-sucedida, redireciona para a página do perfil com parâmetro de sucesso
        header("Location: index.php?controller=usuario&method=meuPerfil&sucesso=1");
        exit;
    } else {
        // Em caso de erro na atualização, mostra mensagem
        echo "Erro ao atualizar os dados.";
        exit;
    }
    }



}
