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

<div class="card">
<!-- Tabela para gestão de tarefas -->
<table class="tabela-tarefas">
    <thead>
        <tr>
            <th>Título</th>
            <th>Tipo da Tarefa</th>
            <th>Vencimento da Tarefa</th>
            <th>Prioridade</th>
            <th>Status</th>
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
                        <span class="tag prioridade-<?= strtolower($tarefa['TASK_PRIORIDADE']) ?>">
                            <?= htmlspecialchars(ucfirst($tarefa['TASK_PRIORIDADE'])) ?>
                        </span>
                    </td>
                    <td>
                        <span class="status status-<?= strtolower($tarefa['TASK_STATUS']) ?>">
                            <?= htmlspecialchars(ucfirst($tarefa['TASK_STATUS'])) ?>
                        </span>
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
<?php if ($totalTarefas > 0): ?>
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
                    <a class="paginacao-item" href="index.php?controller=tarefa&method=gestaoTarefa&pagina=<?= $paginaAtual - 1 ?>&por_pagina=<?= $porPagina ?>" aria-label="Página anterior">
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
                        <a class="paginacao-item" href="index.php?controller=tarefa&method=gestaoTarefa&pagina=<?= $i ?>&por_pagina=<?= $porPagina ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($paginaAtual < $totalPaginas): ?>
                    <a class="paginacao-item" href="index.php?controller=tarefa&method=gestaoTarefa&pagina=<?= $paginaAtual + 1 ?>&por_pagina=<?= $porPagina ?>" aria-label="Próxima página">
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