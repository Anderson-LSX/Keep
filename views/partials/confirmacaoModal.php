<?php
// Conteúdo de um modal de confirmação. A view o inclui dentro de um <template>;
// o script.js copia o template para o #modalContent quando um formulário com
// data-confirmar="id-do-template" é enviado.
// Espera: $tituloModal, $textoModal e $rotuloConfirmar.
?>
<div class="modal-form">
    <h2><?= htmlspecialchars($tituloModal) ?></h2>
    <p><?= htmlspecialchars($textoModal) ?></p>
    <div class="acoes-modal">
        <button type="button" class="btn-outline" data-fechar-modal>Cancelar</button>
        <button type="button" class="btn-perigo" data-acao="confirmar-envio"><?= htmlspecialchars($rotuloConfirmar) ?></button>
    </div>
</div>
