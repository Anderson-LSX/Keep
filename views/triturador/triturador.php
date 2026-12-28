<?php
unset($_SESSION['triturador_sucesso'], $_SESSION['triturador_erro']);
$usuId = (int) ($_SESSION['usuario_logado']['id'] ?? 0);
?>

<div class="card-headers">
    <h1><i class="bi bi-trash"></i> Triturador de papel</h1>
</div>

<?php if (!empty($mensagemSucesso)): ?>
    <div class="alerta-sucesso" style="margin-bottom: 16px;">
        <i class="bi bi-check-circle"></i> <?= htmlspecialchars($mensagemSucesso) ?>
    </div>
<?php endif; ?>

<?php if (!empty($mensagemErro)): ?>
    <div class="alerta-erro" style="margin-bottom: 16px;">
        <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($mensagemErro) ?>
    </div>
<?php endif; ?>

<div class="card-interativo triturador-toolbar">
    <form method="GET" action="index.php" class="triturador-filtros">
        <input type="hidden" name="controller" value="triturador">
        <input type="hidden" name="method" value="triturador">

        <div class="filtro-busca">
            <i class="bi bi-search"></i>
            <input
                type="text"
                name="busca"
                placeholder="Buscar por título, descrição ou álbum..."
                value="<?= htmlspecialchars($filtros['busca'] ?? '') ?>"
            >
        </div>

        <select name="tipo" class="filtro-select">
            <option value="" <?= ($filtros['tipo'] ?? '') === '' ? 'selected' : '' ?>>Todos os itens</option>
            <option value="tarefa" <?= ($filtros['tipo'] ?? '') === 'tarefa' ? 'selected' : '' ?>>Apenas tarefas</option>
            <option value="foto" <?= ($filtros['tipo'] ?? '') === 'foto' ? 'selected' : '' ?>>Apenas fotos</option>
        </select>

        <select name="ordem" class="filtro-select">
            <option value="recente" <?= ($filtros['ordem'] ?? 'recente') === 'recente' ? 'selected' : '' ?>>Excluídos recentemente</option>
            <option value="antigo" <?= ($filtros['ordem'] ?? '') === 'antigo' ? 'selected' : '' ?>>Excluídos há mais tempo</option>
            <option value="nome" <?= ($filtros['ordem'] ?? '') === 'nome' ? 'selected' : '' ?>>Ordem alfabética</option>
        </select>

        <button type="submit" class="btn-padrao">
            <i class="bi bi-funnel"></i> Filtrar
        </button>

        <?php if (!empty($filtros['busca']) || !empty($filtros['tipo']) || ($filtros['ordem'] ?? 'recente') !== 'recente'): ?>
            <a href="index.php?controller=triturador&method=triturador" class="btn-outline">
                Limpar
            </a>
        <?php endif; ?>
    </form>

    <?php if (!empty($itens)): ?>
        <form method="POST" action="index.php?controller=triturador&method=esvaziar" onsubmit="return confirm('Tem certeza que deseja triturar TODOS os itens definitivamente? Esta ação não pode ser desfeita.');">
            <button type="submit" class="btn-perigo">
                <i class="bi bi-fire"></i> Esvaziar triturador
            </button>
        </form>
    <?php endif; ?>
</div>

<?php if (empty($itens)): ?>
    <div class="card-interativo triturador-vazio">
        <i class="bi bi-recycle"></i>
        <h3>O triturador está vazio</h3>
        <p>Itens excluídos em Minhas Tarefas ou Meu Espaço aparecerão aqui para restauração ou exclusão definitiva.</p>
    </div>
<?php else: ?>
    <div class="triturador-lista">
        <?php foreach ($itens as $item): ?>
            <div class="card-interativo triturador-item">
                <div class="triturador-item-info">
                    <div class="triturador-icone">
                        <?php if ($item['tipo_item'] === 'foto'): ?>
                            <img
                                src="index.php?controller=espaco&method=verFoto&id=<?= (int) $item['id'] ?>"
                                alt="<?= htmlspecialchars($item['titulo']) ?>"
                                class="triturador-thumb"
                            >
                        <?php else: ?>
                            <i class="bi bi-card-checklist"></i>
                        <?php endif; ?>
                    </div>

                    <div class="triturador-texto">
                        <div class="triturador-titulo-linha">
                            <span class="triturador-badge <?= $item['tipo_item'] === 'foto' ? 'badge-foto' : 'badge-tarefa' ?>">
                                <?= $item['tipo_item'] === 'foto' ? 'Foto' : 'Tarefa' ?>
                            </span>
                            <strong><?= htmlspecialchars($item['titulo'] ?? 'Sem título') ?></strong>
                        </div>

                        <?php if (!empty($item['descricao'])): ?>
                            <p class="triturador-desc"><?= htmlspecialchars($item['descricao']) ?></p>
                        <?php endif; ?>

                        <small class="triturador-meta">
                            Excluído em:
                            <?= !empty($item['data_exclusao']) ? date('d/m/Y H:i', strtotime($item['data_exclusao'])) : 'Data não registrada' ?>
                            <?php if ($item['tipo_item'] === 'tarefa' && !empty($item['subtitulo'])): ?>
                                • Tipo: <?= htmlspecialchars($item['subtitulo']) ?>
                            <?php endif; ?>
                        </small>
                    </div>
                </div>

                <div class="triturador-acoes">
                    <form method="POST" action="index.php?controller=triturador&method=restaurar">
                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                        <input type="hidden" name="tipo" value="<?= htmlspecialchars($item['tipo_item']) ?>">
                        <button type="submit" class="btn-padrao" title="Restaurar para o local original">
                            <i class="bi bi-arrow-counterclockwise"></i> Restaurar
                        </button>
                    </form>

                    <form method="POST" action="index.php?controller=triturador&method=triturar" onsubmit="return confirm('Triturar definitivamente este item? Não será possível recuperá-lo.');">
                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                        <input type="hidden" name="tipo" value="<?= htmlspecialchars($item['tipo_item']) ?>">
                        <button type="submit" class="btn-perigo" title="Excluir definitivamente">
                            <i class="bi bi-trash-fill"></i> Triturar
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
