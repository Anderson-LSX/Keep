<?php
// Resultado do envio do modal "Editar" (tarefaController::atualizar).
// Sucesso: toast. Erro: o formulário volta preenchido, com a mensagem.
if (!empty($dadosParaView['sucesso'])) {
    require __DIR__ . '/mensagemModal.php';
} else {
    require __DIR__ . '/editarTarefa.php';
}
