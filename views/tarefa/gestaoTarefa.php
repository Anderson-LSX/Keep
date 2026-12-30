<?php require_once __DIR__ . '/../partials/badges.php'; ?>
<!-- Card header -->
<div class="card-headers">
    <h1>Minhas Tarefas</h1>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam.</p>
</div>

<!-- Breadcrumb -->
<div class="breadcrumbs">
    <p class="breadcrumbs-p">
        <a class="breadcrumbs-a" href="index.php?controller=home&method=index">
            Home
        </a> &gt; Minhas tarefas
    </p>
</div>

<?php
$filtros = $filtros ?? ['busca' => '', 'status' => '', 'prioridade' => '', 'tipo' => ''];
$ordem = $ordem ?? 'vencimento';
$direcao = $direcao ?? 'asc';
$porPagina = $porPagina ?? 10;
$visao = $visao ?? 'tabela';
$ehBoard = $visao === 'board';

// Parâmetros que paginação e ordenação precisam manter
$parametros = array_filter($filtros, 'strlen') + ['ordem' => $ordem, 'dir' => $direcao, 'por_pagina' => $porPagina];
$url = function (array $extra) use ($parametros) {
    $query = ['controller' => 'tarefa', 'method' => 'gestaoTarefa'] + array_merge($parametros, $extra);
    return htmlspecialchars('index.php?' . http_build_query($query));
};

// Cabeçalho clicável: o primeiro clique ordena crescente, o seguinte inverte
$cabecalho = function ($chave, $rotulo) use ($url, $ordem, $direcao) {
    $ativo = $ordem === $chave;
    $proxima = $ativo && $direcao === 'asc' ? 'desc' : 'asc';
    $icone = !$ativo ? 'bi-arrow-down-up' : ($direcao === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down');
    $aria = $ativo ? ' aria-sort="' . ($direcao === 'asc' ? 'ascending' : 'descending') . '"' : '';
    return '<th' . $aria . '><a class="th-ordenar" href="' . $url(['ordem' => $chave, 'dir' => $proxima, 'pagina' => 1]) . '">'
        . $rotulo . ' <i class="bi ' . $icone . '"></i></a></th>';
};

$listas = [
    'status'     => ['Todos os status', ['pendente' => 'Pendente', 'concluída' => 'Concluída', 'cancelada' => 'Cancelada', 'atrasada' => 'Atrasada']],
    'prioridade' => ['Todas as prioridades', ['alta' => 'Alta', 'média' => 'Média', 'baixa' => 'Baixa']],
    'tipo'       => ['Todos os tipos', array_combine($tipos ?? [], $tipos ?? [])]
];
?>
<?php
if ($ehBoard) {
    unset($listas['status']); // as colunas do board já são os status
}
// Endereço de cada aba, mantendo os filtros aplicados
$urlAba = function ($aba) use ($filtros) {
    $query = ['controller' => 'tarefa', 'method' => 'gestaoTarefa'] + array_filter($filtros, 'strlen');
    if ($aba === 'board') {
        unset($query['status']);
        $query['visao'] = 'board';
    }
    return htmlspecialchars('index.php?' . http_build_query($query));
};
?>
<!-- Abas: só a selecionada se une ao card -->
<nav class="abas-visao" aria-label="Visões das tarefas">
    <a class="aba-visao<?= $ehBoard ? '' : ' ativa' ?>" href="<?= $urlAba('tabela') ?>"<?= $ehBoard ? '' : ' aria-current="page"' ?>>Visão em tabela</a>
    <a class="aba-visao<?= $ehBoard ? ' ativa' : '' ?>" href="<?= $urlAba('board') ?>"<?= $ehBoard ? ' aria-current="page"' : '' ?>>Meu board</a>
</nav>

<div class="card card-abas">
<!-- Barra de pesquisa e filtros -->
<form class="barra-filtros" method="GET" action="index.php" role="search">
    <input type="hidden" name="controller" value="tarefa">
    <input type="hidden" name="method" value="gestaoTarefa">
    <?php if ($ehBoard): ?>
        <input type="hidden" name="visao" value="board">
    <?php endif; ?>
    <input type="hidden" name="ordem" value="<?= htmlspecialchars($ordem) ?>">
    <input type="hidden" name="dir" value="<?= htmlspecialchars($direcao) ?>">
    <input type="hidden" name="por_pagina" value="<?= (int) $porPagina ?>">

    <input type="search" name="busca" class="filtro-busca" placeholder="Pesquisar por título, tipo ou descrição"
           aria-label="Pesquisar tarefas" value="<?= htmlspecialchars($filtros['busca']) ?>">

    <?php foreach ($listas as $nome => [$todos, $opcoes]): ?>
        <select name="<?= $nome ?>" aria-label="<?= $todos ?>">
            <option value=""><?= $todos ?></option>
            <?php foreach ($opcoes as $valor => $rotulo): ?>
                <option value="<?= htmlspecialchars($valor) ?>"<?= (string) $valor === $filtros[$nome] ? ' selected' : '' ?>><?= htmlspecialchars($rotulo) ?></option>
            <?php endforeach; ?>
        </select>
    <?php endforeach; ?>

    <button type="submit">Pesquisar</button>
    <a class="btn-padrao" href="index.php?controller=tarefa&method=gestaoTarefa<?= $ehBoard ? '&amp;visao=board' : '' ?>">Limpar</a>
</form>

<?php if ($ehBoard): ?>
    <?php require __DIR__ . '/board.php'; ?>
<?php else: ?>
<!-- Tabela para gestão de tarefas -->
<table class="tabela-tarefas">
    <thead>
        <tr>
            <?= $cabecalho('titulo', 'Título') ?>
            <?= $cabecalho('tipo', 'Tipo da Tarefa') ?>
            <?= $cabecalho('vencimento', 'Vencimento da Tarefa') ?>
            <?= $cabecalho('prioridade', 'Prioridade') ?>
            <?= $cabecalho('status', 'Status') ?>
            <th class="th-centro">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($tarefas)): ?>
            <?php foreach ($tarefas as $tarefa): ?>
                <tr>
                    <td><?= htmlspecialchars($tarefa['TASK_TITULO']) ?></td>
                    <td><?= htmlspecialchars($tarefa['TASK_TIPOTAREFA']) ?></td>
                    <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($tarefa['TASK_DATAFIM']))) ?></td>
                    <td>
                        <?= badgePrioridade($tarefa['TASK_PRIORIDADE']) ?>
                    </td>
                    <td>
                        <?= badgeStatus($tarefa['TASK_STATUS']) ?>
                    </td>
                    <td class="acoes">
                        <button class="btn ver" data-acao="ver-tarefa" data-task-id="<?= (int) $tarefa['TASK_ID'] ?>">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn editar" data-acao="editar-tarefa" data-task-id="<?= (int) $tarefa['TASK_ID'] ?>">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn apagar" data-acao="apagar-tarefa" data-task-id="<?= (int) $tarefa['TASK_ID'] ?>">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="sem-tarefas">Nenhuma tarefa encontrada.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
<?php endif; ?>
</div>

<?php
$paginaAtual = $paginaAtual ?? 1;
$totalPaginas = $totalPaginas ?? 1;
$totalTarefas = $totalTarefas ?? 0;
$porPagina = $porPagina ?? 10;
$opcoesPorPagina = $opcoesPorPagina ?? [5, 10, 20, 50];
$inicio = $totalTarefas > 0 ? (($paginaAtual - 1) * $porPagina) + 1 : 0;
$fim = min($paginaAtual * $porPagina, $totalTarefas);
?>
<?php if (!$ehBoard && $totalTarefas > 0): ?>
    <div class="paginacao-barra">
        <div class="paginacao-por-pagina">
            <label for="selectPorPagina">Resultados por página</label>
            <select id="selectPorPagina" class="paginacao-select" data-acao="mudar-por-pagina">
                <?php foreach ($opcoesPorPagina as $opcao): ?>
                    <option value="<?= $opcao ?>"<?= $opcao === $porPagina ? ' selected' : '' ?>><?= $opcao ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="paginacao-direita">
            <span class="paginacao-info">
                <?= $inicio ?> - <?= $fim ?> de <?= $totalTarefas ?>
            </span>

            <nav class="paginacao" aria-label="Paginação de tarefas">
                <?php if ($paginaAtual > 1): ?>
                    <a class="paginacao-item" href="<?= $url(['pagina' => $paginaAtual - 1]) ?>" aria-label="Página anterior">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                <?php else: ?>
                    <span class="paginacao-item desabilitado" aria-disabled="true">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <?php if ($i === $paginaAtual): ?>
                        <span class="paginacao-item ativo" aria-current="page"><?= $i ?></span>
                    <?php else: ?>
                        <a class="paginacao-item" href="<?= $url(['pagina' => $i]) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($paginaAtual < $totalPaginas): ?>
                    <a class="paginacao-item" href="<?= $url(['pagina' => $paginaAtual + 1]) ?>" aria-label="Próxima página">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                <?php else: ?>
                    <span class="paginacao-item desabilitado" aria-disabled="true">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                <?php endif; ?>
            </nav>
        </div>
    </div>
<?php endif; ?>

<div class="area-segura"></div>