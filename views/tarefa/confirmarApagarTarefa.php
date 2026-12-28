<?php
// Modal de confirmação para apagar uma tarefa.
// Carregado via fetch pelo script.js (abrirModalApagar) e injetado no #modalContent do layout.
if (!empty($dadosParaView['erro'])) {
    $tituloModal = 'Apagar tarefa';
    require __DIR__ . '/mensagemModal.php';
    return;
}
$taskId = (int) ($dadosParaView['id'] ?? 0);
?>

<div class="modal-form">
    <h2>Mover para o triturador?</h2>
    <p>A tarefa será enviada para o Triturador de Papel, onde poderá ser restaurada ou excluída definitivamente.</p>
    <div class="acoes-modal">
        <button type="button" class="btn-outline" data-fechar-modal>Cancelar</button>
        <button type="button" class="btn-perigo" data-acao="confirmar-apagar-tarefa" data-task-id="<?= $taskId ?>">Confirmar</button>
    </div>
</div>
