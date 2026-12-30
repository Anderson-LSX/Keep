<?php


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();


// Captura controller e método da URL
if (!isset($_GET['controller']) && !isset($_GET['method'])) {
    if (isset($_SESSION['usuario_logado'])) {
        $controller = 'home';
        $method = 'index';
    } else {
        $controller = 'auth';
        $method = 'login';
    }
} else {
    $controller = $_GET['controller'];
    $method = $_GET['method'];
}

// Rotas livres sem necessidade de login
$rotasLivres = [
    'auth/login',
    'auth/loginSubmit',
    'auth/cadastro',
    'auth/termos',
    'auth/cadastroSubmit',
    'auth/esqueciSenha',
    'auth/validaDadosParaReset',
    'auth/novaSenha',
    'auth/processaNovaSenha',
    'auth/senhaRedefinida'
];

$rotaAtual = "$controller/$method";

// Valida login para rotas que não são livres
if (!in_array($rotaAtual, $rotasLivres)) {
    require_once 'controllers/authController.php';
    if (class_exists('authController') && method_exists('authController', 'checkLogin')) {
        $sessaoAtiva = authController::checkLogin();
        if ($sessaoAtiva === 'expirado') {
            header('Location: index.php?controller=auth&method=login&expirado=1');
            exit;
        }
        if ($sessaoAtiva === false) {
            header('Location: index.php?controller=auth&method=login');
            exit;
        }
    } else {
        die("Erro de autenticação: método checkLogin não encontrado.");
    }
}

// Ajuste para controller 'novaTarefa' -> 'tarefa'
if ($controller === 'novaTarefa') {
    $controller = 'tarefa';
}

// Ajuste para controller 'perfil' -> 'usuario'
if ($controller === 'perfil') {
    $controller = 'usuario';
}

// Verifica se a requisição veio via fetch/AJAX (ex: abertura de modal)
$ehAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Rotas que só existem como modal (telas e envios feitos via fetch pelo script.js).
// Acesso direto pela URL é bloqueado: o usuário volta para a tela de onde o modal é aberto.
$rotasSomenteModal = [
    'tarefa/novaTarefa'            => 'index.php?controller=tarefa&method=gestaoTarefa',
    'tarefa/salvar'                => 'index.php?controller=tarefa&method=gestaoTarefa',
    'tarefa/detalhesTarefa'        => 'index.php?controller=tarefa&method=gestaoTarefa',
    'tarefa/editarTarefa'          => 'index.php?controller=tarefa&method=gestaoTarefa',
    'tarefa/atualizar'             => 'index.php?controller=tarefa&method=gestaoTarefa',
    'tarefa/atualizarStatus'       => 'index.php?controller=tarefa&method=gestaoTarefa',
    'tarefa/confirmarApagarTarefa' => 'index.php?controller=tarefa&method=gestaoTarefa',
    'tarefa/apagarTarefa'          => 'index.php?controller=tarefa&method=gestaoTarefa',
    'definicoes/apagarConta'       => 'index.php?controller=definicoes&method=definicoes',
    'definicoes/salvarSaudacao'    => 'index.php?controller=definicoes&method=definicoes',
    'definicoes/salvarDinamica'    => 'index.php?controller=definicoes&method=definicoes',
    'definicoes/reporSaudacoes'    => 'index.php?controller=definicoes&method=definicoes',
    'definicoes/salvarSenha'       => 'index.php?controller=definicoes&method=definicoes',
    'usuario/apagarContaConfirmada' => 'index.php?controller=definicoes&method=definicoes',
    'definicoes/confirmarTema'     => 'index.php?controller=definicoes&method=definicoes',
    'definicoes/salvarTema'        => 'index.php?controller=definicoes&method=definicoes'
];

if (isset($rotasSomenteModal["$controller/$method"]) && !$ehAjax) {
    header('Location: ' . $rotasSomenteModal["$controller/$method"]);
    exit;
}

$controllerFile = "controllers/{$controller}Controller.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerClass = $controller . "Controller";

    if (class_exists($controllerClass)) {
        $obj = new $controllerClass();

        if (method_exists($obj, $method)) {
            $resultado = $obj->$method();

            // Exceção: se controller for 'home' e método 'index', usa 'home.php' como nome da view
            if ($controller === 'home' && $method === 'index') {
                $viewFile = "views/home/home.php";
            } else {
                $viewFile = "views/{$controller}/{$method}.php";
            }

            if (file_exists($viewFile)) {
                if (is_array($resultado)) {
                    extract($resultado);
                    $dadosParaView = $resultado;
                }

                // Captura o conteúdo da view via buffer
                ob_start();
                require_once $viewFile;
                $conteudo = ob_get_clean();

                if ($ehAjax) {
                    // Requisição via modal -> devolve só o conteúdo puro, sem layout
                    echo $conteudo;
                } else {
                    // Requisição normal (página do site) -> exibe dentro do layout
                    if (isset($_SESSION['usuario_logado'])) {
                        require_once 'controllers/definicoesController.php';
                        $arquivoCss = definicoesController::cssAtivo();
                        require_once 'layout.php';
                    } else {
                        require_once 'layout_public.php';
                    }
                }

            } else {
                echo "Erro: Arquivo da view '$viewFile' não encontrado.";
            }
        } else {
            echo "Erro: Método '$method' não encontrado em $controllerClass.";
        }
    } else {
        echo "Erro: Classe do controller '$controllerClass' não encontrada.";
    }
} else {
    echo "Erro: Arquivo do controller '$controllerFile' não encontrado.";
}
