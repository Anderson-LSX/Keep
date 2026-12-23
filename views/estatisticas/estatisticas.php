<!-- Cabeçalho da página -->
<div class="card-headers">

    <!-- Título -->
    <h1>Estatísticas</h1>

    <!-- Texto Lorem Ipsum -->
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam.</p>

</div>

<!-- Breadcrumb -->
<div class="breadcrumbs">
    <p class="breadcrumbs-p">
        <a class="breadcrumbs-a" href="index.php?controller=home&method=index">
            Home
        </a> &gt; Estatísticas
    </p>
</div>

<!-- Área de estatísticas: menu de seções ao lado + seções -->
<div class="layout-secoes">

    <!-- Menu das seções: cada link rola a página até a seção correspondente -->
    <nav class="card menu-secoes">
        <p class="titulo-secao">Seções</p>
        <ul>
            <li><a href="#resumo">Resumo geral</a></li>
            <li><a href="#status">Por Status</a></li>
            <li><a href="#prioridade">Por Prioridade</a></li>
            <li><a href="#tempo">Por tempo</a></li>
            <li><a href="#outras">Outras análises</a></li>
        </ul>
    </nav>

    <main class="conteudo-secoes">

        <!-- Seção de resumo geral do usuário -->
        <section id="resumo" class="card">
            <h2 class="titulo-secao">Resumo geral</h2>
            <ul>
                <li>Total de tarefas cadastradas: <span class="valor"><?= $estatisticas['total'] ?? 0 ?></span></li>
                <li>Tempo de uso total do sistema: <span class="valor"><?= $estatisticas['diasUso'] ?? 0 ?> dias</span></li>
            </ul>
        </section>

        <!-- Seção de estatísticas por status da tarefa -->
        <section id="status" class="card">
            <h2 class="titulo-secao">Por Status</h2>
            <ul>
                <li>Número de tarefas concluídas: <span class="valor"><?= $estatisticas['concluidas'] ?? 0 ?></span></li>
                <li>Porcentagem de tarefas concluídas: <span class="valor"><?= $estatisticas['concluidasPct'] ?? 0 ?>%</span></li>
                <li>Número de tarefas com prazo vencido: <span class="valor"><?= $estatisticas['vencidas'] ?? 0 ?></span></li>
                <li>Porcentagem de tarefas com prazo vencido: <span class="valor"><?= $estatisticas['vencidasPct'] ?? 0 ?>%</span></li>
                <li>Número de tarefas com prazo pendente: <span class="valor"><?= $estatisticas['pendentes'] ?? 0 ?></span></li>
                <li>Porcentagem de tarefas pendentes: <span class="valor"><?= $estatisticas['pendentesPct'] ?? 0 ?>%</span></li>
            </ul>
        </section>

        <!-- Seção com estatísticas relacionadas à prioridade das tarefas -->
        <section id="prioridade" class="card">
            <h2 class="titulo-secao">Por Prioridade</h2>
            <ul>
                <li>Quantidade de tarefas baixa prioridade: <span class="valor"><?= $estatisticas['baixa'] ?? 0 ?></span></li>
                <li>Porcentagem de tarefas baixa prioridade: <span class="valor"><?= $estatisticas['baixaPct'] ?? 0 ?>%</span></li>
                <li>Quantidade de tarefas média prioridade: <span class="valor"><?= $estatisticas['media'] ?? 0 ?></span></li>
                <li>Porcentagem de tarefas média prioridade: <span class="valor"><?= $estatisticas['mediaPct'] ?? 0 ?>%</span></li>
                <li>Quantidade de tarefas alta prioridade: <span class="valor"><?= $estatisticas['alta'] ?? 0 ?></span></li>
                <li>Porcentagem de tarefas alta prioridade: <span class="valor"><?= $estatisticas['altaPct'] ?? 0 ?>%</span></li>
                <li>Tarefas de prioridade alta ainda pendentes: <span class="valor"><?= $estatisticas['altaPendentes'] ?? 0 ?></span></li>
            </ul>
        </section>

        <!-- Seção de análises relacionadas ao tempo -->
        <section id="tempo" class="card">
            <h2 class="titulo-secao">Por tempo</h2>
            <ul>
                <li>Tarefas criadas neste mês: <span class="valor"><?= $estatisticas['criadasMes'] ?? 0 ?></span></li>
                <li>Tarefas concluídas neste mês: <span class="valor"><?= $estatisticas['concluidasMes'] ?? 0 ?></span></li>
                <li>Tempo médio para concluir uma tarefa (concluídas): <span class="valor"><?= $estatisticas['mediaDias'] ?? 0 ?> dias</span></li>
            </ul>
        </section>

        <!-- Seção final com estatísticas complementares -->
        <section id="outras" class="card">
            <h2 class="titulo-secao">Outras análises</h2>
            <ul>
                <li>Tarefas sem data de realização e já com prazo vencido: <span class="valor"><?= $estatisticas['semRealizacao'] ?? 0 ?></span></li>
                <li>Média de tarefas criadas por semana nos últimos 30 dias: <span class="valor"><?= $estatisticas['mediaSemanal'] ?? 0 ?></span></li>
            </ul>
        </section>

    </main>
</div>
