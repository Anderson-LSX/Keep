<?php
// Modal de confirmação da troca de tema (carregado via fetch pelo script.js)
$tema = $dadosParaView['tema'] ?? 'default';
$rotulo = $dadosParaView['rotulo'] ?? 'Default';
?>

<div class="modal-form" id="confirmacaoTema">
    <h2>Aplicar tema?</h2>
    <p>Deseja aplicar o tema <strong><?= htmlspecialchars($rotulo) ?></strong>?</p>

    <div class="acoes-modal">
        <button type="button" class="btn-outline" data-fechar-modal>Cancelar</button>
        <button type="button" data-acao="aplicar-tema" data-tema="<?= htmlspecialchars($tema) ?>">Aplicar</button>
    </div>
</div>
