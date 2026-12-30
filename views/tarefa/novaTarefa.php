<!-- Conteúdo do modal "Nova tarefa" (carregado via fetch pelo script.js - abrirModal) -->

<h1>Nova tarefa</h1>

<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam.</p>

<!-- Mensagem de erro, se existir -->
<?php if (!empty($dadosParaView['erro'])): ?>
    <span data-toast="erro" hidden><?= htmlspecialchars($dadosParaView['erro']) ?></span>
<?php endif; ?>

<!-- Formulário de Nova Tarefa -->
<form method="POST" action="index.php?controller=tarefa&method=salvar" class="modal-form">

    <!-- Campo: Título da Tarefa -->
    <label for="titulo">Título da tarefa*</label><br>
    <input type="text" id="titulo" name="titulo" required
        value="<?= htmlspecialchars($dadosParaView['titulo'] ?? '') ?>"><br>

    <!-- Campo: Tipo da Tarefa -->
    <label for="tipotarefa">Tipo da tarefa*</label><br>
    <input type="text" id="tipotarefa" name="tipotarefa" required
        value="<?= htmlspecialchars($dadosParaView['tipotarefa'] ?? '') ?>"><br>

    <!-- Campo: Prioridade da Tarefa -->
    <label>Prioridade*</label><br>
    <!-- Semáforo: o radio continua no formulário, mas quem aparece é a badge -->
    <div class="semaforo" role="radiogroup" aria-label="Prioridade">
        <?php foreach (['baixa' => 'verde', 'média' => 'amarelo', 'alta' => 'vermelho'] as $valor => $cor): ?>
            <label>
                <input type="radio" name="prioridade" value="<?= $valor ?>"<?= strtolower($dadosParaView['prioridadePadrao'] ?? '') === $valor ? ' checked' : '' ?>>
                <span class="badge badge-prio badge-prio-<?= $cor ?>"><?= ucfirst($valor) ?></span>
            </label>
        <?php endforeach; ?>
    </div>

    <!-- Campo: Data de Vencimento -->
    <label for="datafim">Data de Vencimento*</label><br>
    <input 
        type="datetime-local"                     
        id="datafim"                             
        name="datafim"                           
        value="<?= isset($dadosParaView['dataVencimento']) ? htmlspecialchars($dadosParaView['dataVencimento']) : '' ?>" 
    >
<br>
    <!-- Campo: Descrição da Tarefa -->
    <label for="descricao">Descrição</label><br>
    <textarea 
        id="descricao" 
        name="descricao"
        placeholder="<?= isset($dadosParaView['descricaoPlaceholder']) ? htmlspecialchars($dadosParaView['descricaoPlaceholder']) : '' ?>"
        maxlength="280"><?= isset($dadosParaView['descricaoConteudo']) ? htmlspecialchars($dadosParaView['descricaoConteudo']) : '' ?></textarea>

    <!-- Botão Salvar -->
    <div class="acoes-modal">
        <button type="submit">
            Salvar Tarefa
        </button>
    </div>
</form>