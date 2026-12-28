<?php
// Importa a model que cuida dos dados do usuário
require_once __DIR__ . '/../models/authModel.php';

class authController {

    private $authModel; // atributo para a model
    private const SESSION_TIMEOUT = 3600; // tempo de inatividade em segundos

    public function __construct() {
        $this->authModel = new authModel();
    }

    // =================== LOGIN ===================
    // Método estático para checar se o usuário está logado e sessão válida
    
    public static function checkLogin() {
        if (!isset($_SESSION['usuario_logado'])) {
            return false;
        }

        if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > self::SESSION_TIMEOUT)) {
            session_unset();
            session_destroy();
            return 'expirado';
        }

        $_SESSION['LAST_ACTIVITY'] = time();
        return true;
    }

    // Exibe a página de login
    public function login() {
        // Inicializa variáveis que serão enviadas para a view
        $sessao_expirada = false;
        $erro_login = '';

        if (isset($_GET['expirado']) && $_GET['expirado'] == 1) {
            $sessao_expirada = true;
        }

        // Busca mensagem de erro de login na sessão, se existir
        if (isset($_SESSION['erro_login'])) {
            $erro_login = $_SESSION['erro_login'];
            unset($_SESSION['erro_login']); // Limpa o erro para próxima requisição
        }

        // Retorna os dados que serão usados na view
        return [
            'sessao_expirada' => $sessao_expirada,
            'erro_login' => $erro_login
        ];
    }

    // Processa o formulário de login enviado pelo usuário
    public function loginSubmit() {
        $login = trim($_POST['login'] ?? ''); // Remove espaços extras
        $senha = $_POST['senha'] ?? ''; // Captura senha

        // Validação básica: campos obrigatórios
        if (empty($login) || empty($senha)) {
            $_SESSION['erro_login'] = "Login e senha são obrigatórios.";
            header("Location: index.php?controller=auth&method=login");
            exit;
        }

         // Busca usuário no banco via model
        $usuario = $this->authModel->findByLogin($login);

        // Valida se usuário existe e senha está correta
        if ($usuario && password_verify($senha, $usuario['usu_senha'])) {
            // Cria sessão para usuário logado
            $_SESSION['usuario_logado'] = $login;
            $_SESSION['usuario_nome'] = $usuario['usu_nome'];
            $_SESSION['usuario_id'] = $usuario['usu_id'];
            unset($_SESSION['saudacao_dinamica']); // nova saudação a cada login
            $_SESSION['LAST_ACTIVITY'] = time();

            // Flag para mostrar o skeleton (carregamento simulado) apenas após login
            $_SESSION['show_skeleton'] = true;

            // Redireciona para página inicial após login
            header("Location: index.php?controller=home&method=index");
            exit;
        } else {
            // Usuário não encontrado ou senha incorreta
            $_SESSION['erro_login'] = $usuario ? "Senha incorreta." : "Usuário não encontrado.";
            header("Location: index.php?controller=auth&method=login");
            exit;
        }
    }

    // =================== RECUPERAÇÃO DE SENHA ===================

    public function esqueciSenha() {
        $erro = $_SESSION['erro_esqueci_senha'] ?? null;
        $dados = $_SESSION['dados_esqueci_senha'] ?? [];

        unset($_SESSION['erro_esqueci_senha'], $_SESSION['dados_esqueci_senha']);

        return [
            'erro' => $erro,
            'dados' => $dados
        ];
    }

    public function validaDadosParaReset() {
        $nome = trim($_POST['nome'] ?? '');
        $idade = trim($_POST['idade'] ?? '');
        $login = trim($_POST['login'] ?? '');

        $dados = ['nome' => $nome, 'idade' => $idade, 'login' => $login];

        if (!$nome || !$idade || !$login) {
            $_SESSION['erro_esqueci_senha'] = "Todos os campos são obrigatórios.";
            $_SESSION['dados_esqueci_senha'] = $dados;
            header('Location: index.php?controller=auth&method=esqueciSenha');
            exit;
        }

        if (!filter_var($idade, FILTER_VALIDATE_INT)) {
            $_SESSION['erro_esqueci_senha'] = "Idade inválida.";
            $_SESSION['dados_esqueci_senha'] = $dados;
            header('Location: index.php?controller=auth&method=esqueciSenha');
            exit;
        }

        $usuario = $this->authModel->findByNomeIdadeLogin($nome, (int)$idade, $login);

        if ($usuario) {
            $_SESSION['reset_login'] = $login;
            unset($_SESSION['erro_esqueci_senha'], $_SESSION['dados_esqueci_senha']);
            header('Location: index.php?controller=auth&method=novaSenha');
            exit;
        } else {
            $_SESSION['erro_esqueci_senha'] = "Dados inválidos para redefinição de senha.";
            $_SESSION['dados_esqueci_senha'] = $dados;
            header('Location: index.php?controller=auth&method=esqueciSenha');
            exit;
        }
    }

    public function novaSenha() {
        if (!isset($_SESSION['reset_login'])) {
            $this->recomecarRecuperacao();
        }

        $erro = $_SESSION['erro_nova_senha'] ?? null;
        unset($_SESSION['erro_nova_senha']);

        return ['erro' => $erro];
    }

    // Sem sessão de recuperação, volta ao Passo 1 com o aviso
    private function recomecarRecuperacao() {
        $_SESSION['erro_esqueci_senha'] = 'Sessão expirada. Recomece o processo.';
        header('Location: index.php?controller=auth&method=esqueciSenha');
        exit;
    }

    public function processaNovaSenha() {
        if (!isset($_SESSION['reset_login'])) {
            $this->recomecarRecuperacao();
        }

        // Sem trim: o login compara a senha exatamente como foi digitada
        $novaSenha = $_POST['nova_senha'] ?? '';
        $confirmar = $_POST['confirmar_senha'] ?? '';
        $login = $_SESSION['reset_login'];

        $erro = null;
        if (!preg_match('/^.{6,}$/us', $novaSenha)) {
            $erro = 'A nova senha deve ter no mínimo 6 caracteres.';
        } elseif ($novaSenha !== $confirmar) {
            $erro = 'A confirmação não confere com a nova senha.';
        }

        if ($erro) {
            $_SESSION['erro_nova_senha'] = $erro;
            header('Location: index.php?controller=auth&method=novaSenha');
            exit;
        }

        $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
        $sucesso = $this->authModel->updateSenha($login, $senhaHash);

        if ($sucesso) {
            unset($_SESSION['reset_login']);
            header('Location: index.php?controller=auth&method=senhaRedefinida');
            exit;
        }

        $_SESSION['erro_nova_senha'] = 'Falha ao atualizar senha. Tente novamente.';
        header('Location: index.php?controller=auth&method=novaSenha');
        exit;
    }

    public function senhaRedefinida() {
        return [];
    }

    // =================== CADASTRO ===================

   public function cadastro() {
    // Recupera dados e erros da sessão se existirem
    $erros = $_SESSION['erros_cadastro'] ?? [];
    $dados = $_SESSION['dados_cadastro'] ?? [];

    unset($_SESSION['erros_cadastro'], $_SESSION['dados_cadastro']);

    return [
        'errosPrincipal' => $erros['principal'] ?? null,
        'erroCheckbox' => $erros['aceita_termos'] ?? null,
        'nomeVal' => htmlspecialchars($dados['nome'] ?? ''),
        'apelidoVal' => htmlspecialchars($dados['apelido'] ?? ''),
        'idadeVal' => htmlspecialchars($dados['idade'] ?? ''),
        'loginVal' => htmlspecialchars($dados['login'] ?? ''),
        'aceitaTermosChecked' => !empty($dados['aceitaTermos']) ? 'checked' : ''
    ];
}


    // Página pública com os termos de uso
    public function termos() {
        return [];
    }

    public function cadastroSubmit() {
        $nome = trim($_POST['nome'] ?? '');
        $apelido = trim($_POST['apelido'] ?? '');
        $idade = trim($_POST['idade'] ?? '');
        $login = trim($_POST['login'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $repeteSenha = $_POST['repetir_senha'] ?? '';
        $aceitaTermos = $_POST['aceita_termos'] ?? '';

        $erroPrincipal = null;
        $erroCheckbox = null;

        // Verifica se login já existe - prioridade alta
        if ($this->authModel->existsLogin($login)) {
            $erroPrincipal = "Login já está em uso. Escolha outro.";
        } else {
            if ($nome === '' || $idade === '' || $login === '') {
                $erroPrincipal = 'Todos os campos, exceto "apelido" são de preenchimento obrigatório.';
            } elseif ($senha === '' || $repeteSenha === '') {
                $erroPrincipal = 'Todos os campos, exceto "apelido" são de preenchimento obrigatório.';
            } elseif (filter_var($idade, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]) === false) {
                $erroPrincipal = 'A idade deve ser um número entre 1 e 120.';
            } elseif (!preg_match('/^.{6,}$/us', $senha)) {
                $erroPrincipal = 'A senha deve ter no mínimo 6 caracteres.';
            } elseif ($senha !== $repeteSenha) {
                $erroPrincipal = 'As senhas não conferem.';
            }
        }

        if (!$aceitaTermos) {
            $erroCheckbox = "Você deve aceitar os termos para continuar.";
        }

            if ($erroPrincipal || $erroCheckbox) {
        $_SESSION['erros_cadastro'] = [
            'principal' => $erroPrincipal,
            'aceita_termos' => $erroCheckbox
        ];
        $_SESSION['dados_cadastro'] = [
            'nome' => $nome,
            'apelido' => $apelido,
            'idade' => $idade,
            'login' => $login,
            'aceitaTermos' => $aceitaTermos
        ];
        header("Location: index.php?controller=auth&method=cadastro");
        exit;
        }

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $dadosUsuario = [
            'nome' => $nome,
            'apelido' => $apelido,
            'idade' => (int)$idade,
            'login' => $login,
            'senhaHash' => $senhaHash
        ];

        // A gravação pode falhar devolvendo false ou lançando exceção: tratamos as duas
        $erroGravacao = 'Não foi possível concluir o cadastro. Tente novamente.';
        try {
            $inseriu = $this->authModel->insertUser($dadosUsuario);
        } catch (mysqli_sql_exception $e) {
            $inseriu = false;
            if ($e->getCode() === 1062) { // registro duplicado
                $erroGravacao = 'Login já está em uso. Escolha outro.';
            }
        }

        if ($inseriu) {
            return ['sucesso' => 'Cadastro realizado com sucesso! Faça login a seguir.'];
        }

        // Volta ao cadastro com a mensagem, mantendo os dados (menos as senhas)
        $_SESSION['erros_cadastro'] = ['principal' => $erroGravacao];
        $_SESSION['dados_cadastro'] = [
            'nome' => $nome,
            'apelido' => $apelido,
            'idade' => $idade,
            'login' => $login,
            'aceitaTermos' => $aceitaTermos
        ];
        header("Location: index.php?controller=auth&method=cadastro");
        exit;
    }

    // =================== LOGOUT ===================

    public function logout() {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?controller=auth&method=login");
        exit;
    }
}
