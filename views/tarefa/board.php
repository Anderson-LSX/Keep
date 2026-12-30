<?php
// Kanban de Minhas tarefas, incluído por views/tarefa/gestaoTarefa.php.
// Uma coluna por status; mover um card troca o status (script.js -> tarefa/atualizarStatus).
// Espera: $tarefas. Usa as badges de views/partials/badges.php.

// Chave = status sem acento; 'recebe' = se o usuário pode soltar cards na coluna
$colunas = [
    'pendente'  => ['status' => 'PENDENTE',  'rotulo' => 'Pendente',  'recebe' => true],
    'atrasada'  => ['status' => 'ATRASADA',  'rotulo' => 'Atrasada',  'recebe' => false],
    'concluida' => ['status' => 'CONCLUÍDA', 'rotulo' => 'Concluída', 'recebe' => true],
    'cancelada' => ['status' => 'CANCELADA', 'rotulo' => 'Cancelada', 'recebe' => true]
];

$porColuna = array_fill_keys(array_keys($colunas), []);
foreach ($tarefas as $tarefa) {
    $chave = badgeNormalizar($tarefa['TASK_STATUS']);
    $porColuna[isset($porColuna[$chave]) ? $chave : 'pendente'][] = $tarefa;
}
?>

<div class="board">
    <?php foreach ($colunas as $chave => $coluna): ?>
        <section class="board-coluna"<?= $coluna['recebe'] ? ' data-status="' . $coluna['status'] . '"' : '' ?>>
            <h2 class="titulo-secao board-titulo">
                <?= $coluna['rotulo'] ?> <span class="board-total"><?= count($porColuna[$chave]) ?></span>
            </h2>
            <?php if (!$coluna['recebe']): ?>
                <p class="board-aviso">Definida pelo sistema</p>
            <?php endif; ?>

            <div class="board-lista">
                <?php foreach ($porColuna[$chave] as $tarefa): ?>
                    <article class="board-card" draggable="true" data-task-id="<?= (int) $tarefa['TASK_ID'] ?>">
                        <strong><?= htmlspecialchars($tarefa['TASK_TITULO']) ?></strong>
                        <span class="board-info"><?= htmlspecialchars($tarefa['TASK_TIPOTAREFA']) ?></span>
                        <span class="board-info">
                            <i class="bi bi-calendar-event"></i>
                            <?= htmlspecialchars(date('d/m/Y H:i', strtotime($tarefa['TASK_DATAFIM']))) ?>
                        </span>
                        <div class="board-rodape">
                            <?= badgePrioridade($tarefa['TASK_PRIORIDADE']) ?>
                            <div>
                                <button type="button" class="btn ver" data-acao="ver-tarefa" data-task-id="<?= (int) $tarefa['TASK_ID'] ?>" title="Ver"><i class="bi bi-eye"></i></button>
                                <button type="button" class="btn editar" data-acao="editar-tarefa" data-task-id="<?= (int) $tarefa['TASK_ID'] ?>" title="Editar"><i class="bi bi-pencil"></i></button>
                                <button type="button" class="btn apagar" data-acao="apagar-tarefa" data-task-id="<?= (int) $tarefa['TASK_ID'] ?>" title="Apagar"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>
