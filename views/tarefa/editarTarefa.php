<!-- Conteúdo do modal "Editar" (carregado via fetch pelo script.js - abrirModalEditar) -->
<h2>Editar Tarefa</h2>

<?php if (!empty($dadosParaView['erroCarregar'])): ?>
    <!-- Tarefa não encontrada: só a mensagem, sem formulário -->
    <p class="msg-erro msg-erro-form"><?= htmlspecialchars($dadosParaView['erroCarregar']) ?></p>
<?php return; endif; ?>

<!-- Mensagem de erro do envio, se existir (vem só nesta resposta, não fica guardada) -->
<?php if (!empty($dadosParaView['erro'])): ?>
    <span data-toast="erro" hidden><?= htmlspecialchars($dadosParaView['erro']) ?></span>
<?php endif; ?>

<!-- Formulário de edição -->
<form method="POST" action="index.php?controller=tarefa&method=atualizar" class="modal-form">
    <input type="hidden" name="task_id" value="<?= htmlspecialchars($dadosParaView['id'] ?? '') ?>">

    <label for="titulo">Título*</label><br>
    <input type="text" id="titulo" name="titulo" required
        value="<?= htmlspecialchars($dadosParaView['titulo'] ?? '') ?>"><br>

    <label for="tipotarefa">Tipo*</label><br>
    <input type="text" id="tipotarefa" name="tipotarefa" required
        value="<?= htmlspecialchars($dadosParaView['tipo'] ?? '') ?>"><br>

    <label>Prioridade*</label><br>
    <!-- Semáforo: o radio continua no formulário, mas quem aparece é a badge -->
    <div class="semaforo" role="radiogroup" aria-label="Prioridade">
        <?php foreach (['baixa' => 'verde', 'média' => 'amarelo', 'alta' => 'vermelho'] as $valor => $cor): ?>
            <label>
                <input type="radio" name="prioridade" value="<?= $valor ?>"<?= strtolower($dadosParaView['prioridade'] ?? '') === $valor ? ' checked' : '' ?>>
                <span class="badge badge-prio badge-prio-<?= $cor ?>"><?= ucfirst($valor) ?></span>
            </label>
        <?php endforeach; ?>
    </div>

    <label for="datafim">Data de Vencimento*</label><br>
    <input type="datetime-local" id="datafim" name="datafim"
        value="<?= isset($dadosParaView['dataVencimento']) ? htmlspecialchars($dadosParaView['dataVencimento']) : '' ?>">

    <label for="status">Status*</label><br>
    <select id="status" name="status">
        <?php foreach ($dadosParaView['statusOpcoes'] ?? [] as $opcao): ?>
            <option value="<?= htmlspecialchars($opcao) ?>"<?= $opcao === ($dadosParaView['status'] ?? '') ? ' selected' : '' ?>>
                <?= htmlspecialchars(ucfirst(strtolower(strtr($opcao, ['Í' => 'í'])))) ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label for="descricao">Descrição</label><br>
    <textarea id="descricao" name="descricao"
        maxlength="280"><?= htmlspecialchars($dadosParaView['descricao'] ?? '') ?></textarea>

    <div class="acoes-modal">
        <button type="submit">Salvar Alterações</button>
    </div>
</form>
