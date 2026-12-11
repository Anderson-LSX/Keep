<?php
// Resultado do envio do modal "Nova tarefa" (tarefaController::salvar).
// Sucesso: confirmação no modal. Erro: o formulário volta preenchido, com a mensagem.
if (!empty($dadosParaView['sucesso'])) {
    $tituloModal = 'Nova tarefa';
    require __DIR__ . '/mensagemModal.php';
} else {
    require __DIR__ . '/novaTarefa.php';
}
