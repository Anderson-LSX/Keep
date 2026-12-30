<!DOCTYPE html>
<html lang="pt-BR">


    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
        <!-- Link único para CSS -->
        <link rel="stylesheet" href="public/css/<?= htmlspecialchars($arquivoCss ?? 'style.css') ?>" id="folha-tema" />
        <!-- Icones menu -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

        <link rel="icon" type="image/png" href="public/img/favicon-2-do-it.png" />

        <title>LSix 2Do-It.</title>
    </head>

    <body>


        <div class="logo-topo-pagina">
            <img src="public/img/logo-2-do-it-compacto.png" alt="2Do it.">
        </div>

        <a href="index.php?controller=auth&method=logout" class="btn-sair-topo">
            <i class="bi bi-box-arrow-right"></i>
            <span>Sair</span>
        </a>

        <nav class="menu-lateral-slide">
            <div class="menu-topo">
                <button type="button" class="menu-tab" data-acao="toggle-menu" aria-label="Alternar menu lateral">
                    <span class="menu-tab-icone" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
            </div>
            <ul>
                <li><a href="#" data-acao="abrir-modal-nova-tarefa">
                    <i class="bi bi-plus-lg"></i>
                    <span>Nova Tarefa</span>
                    </a>
                </li>

                <li><a href="index.php?controller=home&method=index" class="<?= ($controller ?? '') === 'home' ? 'ativo' : '' ?>">
                    <i class="bi bi-house"></i>
                    <span>Home</span>
                    </a>
                </li>

                <li><a href="index.php?controller=tarefa&method=gestaoTarefa" class="<?= ($controller ?? '') === 'tarefa' ? 'ativo' : '' ?>">
                    <i class="bi bi-card-checklist"></i>
                    <span>Minhas tarefas</span>
                    </a>
                </li>

                <li><a href="index.php?controller=estatisticas&method=estatisticas" class="<?= ($controller ?? '') === 'estatisticas' ? 'ativo' : '' ?>">
                    <i class="bi bi-bar-chart"></i>
                    <span>Estatísticas</span>
                    </a>
                </li>
        
                <li><a href="index.php?controller=perfil&method=meuPerfil" class="<?= ($controller ?? '') === 'usuario' ? 'ativo' : '' ?>">
                    <i class="bi bi-person"></i>
                    <span>Perfil</span>
                    </a>
                </li>
        
                <li><a href="index.php?controller=espaco&method=espaco" class="<?= ($controller ?? '') === 'espaco' ? 'ativo' : '' ?>">
                    <i class="bi bi-card-image"></i>
                    <span>Meu espaço</span>
                    </a>
                </li>

                <li><a href="index.php?controller=triturador&method=triturador" class="<?= ($controller ?? '') === 'triturador' ? 'ativo' : '' ?>">
                    <i class="bi bi-trash"></i>
                    <span>Triturador de papel</span>
                    </a>
                </li>

                <li class="menu-divisor"><a href="index.php?controller=definicoes&method=definicoes" class="<?= ($controller ?? '') === 'definicoes' ? 'ativo' : '' ?>">
                    <i class="bi bi-gear"></i>
                    <span>Definições</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        

        <div class="main-content">
            <?php
                if (isset($conteudo)) {echo $conteudo;}
                // Conteúdo das views injetado aqui
            ?>
            <div class="area-segura"></div>
        </div>

        <!-- Skeleton: exibição breve após o login, só para simular o carregamento da página.
             Reproduz a home: mesmas classes e mesma quantidade de objetos (cabeçalho, card interativo,
             6 cards numéricos e 3 cards de tabela). Para mostrar em todas as páginas, remova a condição da flag. -->
        <?php if (isset($_SESSION['show_skeleton']) && $_SESSION['show_skeleton'] === true): ?>
        <div class="skeleton-pagina" aria-hidden="true">

            <div class="card-headers">
                <div class="skeleton-linha skeleton-h1"></div>
            </div>

            <div class="card-interativo">
                <div class="skeleton-linha skeleton-texto"></div>
                <div class="skeleton-linha skeleton-texto skeleton-linha-curta skeleton-extra"></div>
            </div>

            <div class="card-views-home-father">
                <div class="card-views-home">
                    <span class="skeleton-linha skeleton-rotulo"></span>
                    <p><span class="skeleton-linha skeleton-numero"></span></p>
                </div>
                <div class="card-views-home">
                    <span class="skeleton-linha skeleton-rotulo"></span>
                    <span class="skeleton-linha skeleton-rotulo skeleton-rotulo-curto"></span>
                    <span class="skeleton-linha skeleton-rotulo skeleton-rotulo-curto skeleton-extra"></span>
                    <p><span class="skeleton-linha skeleton-numero"></span></p>
                </div>
                <div class="card-views-home">
                    <span class="skeleton-linha skeleton-rotulo"></span>
                    <span class="skeleton-linha skeleton-rotulo skeleton-rotulo-curto skeleton-extra"></span>
                    <p><span class="skeleton-linha skeleton-numero"></span></p>
                </div>
                <div class="card-views-home">
                    <span class="skeleton-linha skeleton-rotulo"></span>
                    <p><span class="skeleton-linha skeleton-numero"></span></p>
                </div>
                <div class="card-views-home">
                    <span class="skeleton-linha skeleton-rotulo"></span>
                    <p><span class="skeleton-linha skeleton-numero"></span></p>
                </div>
                <div class="card-views-home">
                    <span class="skeleton-linha skeleton-rotulo"></span>
                    <p><span class="skeleton-linha skeleton-numero"></span></p>
                </div>
            </div>

            <div class="card">
                <div class="skeleton-linha skeleton-subtitulo"></div>
                <hr><br>
                <table class="tabela-tarefas">
                    <thead>
                        <tr>
                            <th class="skeleton-col-id"><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th class="skeleton-col-titulo"><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($i = 0; $i < 6; $i++): ?>
                        <tr>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                        </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <div class="skeleton-linha skeleton-subtitulo"></div>
                <hr><br>
                <table class="tabela-tarefas">
                    <thead>
                        <tr>
                            <th class="skeleton-col-id"><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th class="skeleton-col-titulo"><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($i = 0; $i < 3; $i++): ?>
                        <tr>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                        </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <div class="skeleton-linha skeleton-subtitulo"></div>
                <hr><br>
                <table class="tabela-tarefas">
                    <thead>
                        <tr>
                            <th class="skeleton-col-id"><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th class="skeleton-col-titulo"><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                            <th><div class="skeleton-linha skeleton-celula-cab"></div></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($i = 0; $i < 3; $i++): ?>
                        <tr>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                            <td><div class="skeleton-linha skeleton-celula"></div></td>
                        </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>

        </div>
        <?php
        // reseta a flag para não repetir
        $_SESSION['show_skeleton'] = false;
        endif; ?>

        <!-- Footer fixo -->
        <footer class="footer">
            <p>
                &copy; <?= date('Y') ?> LSiX 2Do-it. Todos os direitos reservados.
            </p>
        </footer>

        <!-- Modal -->
        <!-- Área dos toasts (preenchida pelo script.js) -->
        <div id="toasts" class="toasts" aria-live="polite"></div>

        <div id="overlay">
            <div id="modalContent">
        <!-- Conteúdo da view será injetado aqui -->
            </div>
        </div>

        


        


<!-- Script único para JS -->
        <script src="public/js/script.js"></script> 
    </body>

</html>
