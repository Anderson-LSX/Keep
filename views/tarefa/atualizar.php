<?php
// Resultado do envio do modal "Editar" (tarefaController::atualizar).
// Sucesso: confirmação no modal. Erro: o formulário volta preenchido, com a mensagem.
if (!empty($dadosParaView['sucesso'])) {
    $tituloModal = 'Editar Tarefa';
    require __DIR__ . '/mensagemModal.php';
} else {
    require __DIR__ . '/editarTarefa.php';
}
