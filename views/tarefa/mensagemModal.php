<?php
// Resultado de uma ação feita pelo modal: o script.js o transforma em toast.
// Incluída pelas views salvar.php, atualizar.php, apagarTarefa.php e confirmarApagarTarefa.php.
// Espera: $dadosParaView['sucesso'] ou $dadosParaView['erro'].
// No sucesso, data-recarregar atualiza a página antes do toast; no erro, data-fecha-modal fecha o modal.
$ehSucesso = !empty($dadosParaView['sucesso']);
?>
<span data-toast="<?= $ehSucesso ? 'sucesso' : 'erro' ?>" <?= $ehSucesso ? 'data-recarregar="1"' : 'data-fecha-modal="1"' ?> hidden><?= htmlspecialchars($ehSucesso ? $dadosParaView['sucesso'] : ($dadosParaView['erro'] ?? 'Ocorreu um erro.')) ?></span>
