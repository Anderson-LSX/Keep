<?php
// Mensagem de resultado exibida dentro de um modal (confirmação de sucesso ou erro).
// Incluída pelas views salvar.php, atualizar.php, apagarTarefa.php e confirmarApagarTarefa.php.
// Espera: $tituloModal e $dadosParaView['sucesso'] ou $dadosParaView['erro'].
// No sucesso, data-recarregar avisa o script.js para recarregar a página ao fechar o modal.
$ehSucesso = !empty($dadosParaView['sucesso']);
?>
<div class="modal-form"<?= $ehSucesso ? ' data-recarregar="1"' : '' ?>>
    <h2><?= htmlspecialchars($tituloModal) ?></h2>

    <?php if ($ehSucesso): ?>
        <p class="msg-sucesso msg-sucesso-form"><?= htmlspecialchars($dadosParaView['sucesso']) ?></p>
    <?php else: ?>
        <p class="msg-erro msg-erro-form"><?= htmlspecialchars($dadosParaView['erro'] ?? 'Ocorreu um erro.') ?></p>
    <?php endif; ?>

    <div class="acoes-modal">
        <button type="button" onclick="fecharModal()">OK</button>
    </div>
</div>
