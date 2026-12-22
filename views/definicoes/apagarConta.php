<?php
// View do modal de confirmação para apagar a conta.
// É carregada via fetch pelo script.js (abrirModalApagarConta) e injetada no #modalContent do layout.
// A palavra de confirmação vem do controller (definicoesController::apagarConta).
$palavraConfirmacao = $dadosParaView['palavraConfirmacao'] ?? '';
?>

<div class="modal-form">
    <h2>Pronto para virar fumaça?</h2>
    <p>"Assim como o Gato de Cheshire, seus dados vão sumir sem deixar vestígios (nem mesmo o sorriso)."</p>

    <label for="confirmaApagarConta">Digite <strong><?= htmlspecialchars($palavraConfirmacao) ?></strong> para confirmar:</label>
    <input type="text" id="confirmaApagarConta" autocomplete="off"
           data-palavra="<?= htmlspecialchars($palavraConfirmacao) ?>">

    <!-- Erro do envio (preenchido pelo script.js) -->
    <p id="msgApagarConta" class="msg-erro msg-erro-campo oculto" role="alert"></p>

    <div class="acoes-modal">
        <button type="button" class="btn-outline" data-fechar-modal>Cancelar</button>
        <button type="button" class="btn-perigo" id="btnConfirmarApagarConta" disabled>Apagar</button>
    </div>
</div>
