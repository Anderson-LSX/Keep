<?php
if (!isset($dadosParaView)) {
    echo "ERRO: dadosParaView não está definido.";
    exit;
}
?>

<!-- Conteúdo do modal "Ver" (carregado via fetch pelo script.js - abrirModalVer) -->
<h2>Detalhes da Tarefa</h2>

<?php if (!empty($dadosParaView['erro'])): ?>
    <!-- Tarefa não encontrada: só a mensagem -->
    <p class="msg-erro msg-erro-form"><?= htmlspecialchars($dadosParaView['erro']) ?></p>
<?php return; endif; ?>

<!-- Exibição dos campos -->
<p><strong>Título:</strong> <?= htmlspecialchars($dadosParaView['titulo'] ?? '') ?></p>
<p><strong>Tipo:</strong> <?= htmlspecialchars($dadosParaView['tipo'] ?? '') ?></p>
<p><strong>Prioridade:</strong> <?= htmlspecialchars($dadosParaView['prioridade'] ?? '') ?></p>
<p><strong>Data de Vencimento:</strong> 
    <?= isset($dadosParaView['dataVencimento']) ? date('d/m/Y H:i', strtotime($dadosParaView['dataVencimento'])) : '' ?>
</p>
<p><strong>Descrição:</strong><br>
    <?= nl2br(htmlspecialchars($dadosParaView['descricao'] ?? '')) ?>
</p>
