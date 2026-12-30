<!-- Card header -->
<div class="card-headers">
    <h1>Triturador de papel</h1>
    <p>Itens excluídos ficam aqui até serem restaurados ou triturados definitivamente.</p>
</div>

<!-- Breadcrumb -->
<div class="breadcrumbs">
    <p class="breadcrumbs-p">
        <a class="breadcrumbs-a" href="index.php?controller=home&method=index">Home</a> &gt; Triturador de papel
    </p>
</div>

<!-- Retorno das ações (exibido como toast pelo script.js) -->
<?php if (!empty($mensagemSucesso)): ?>
    <span data-toast="sucesso" hidden><?= htmlspecialchars($mensagemSucesso) ?></span>
<?php endif; ?>
<?php if (!empty($mensagemErro)): ?>
    <span data-toast="erro" hidden><?= htmlspecialchars($mensagemErro) ?></span>
<?php endif; ?>

<!-- Barra de pesquisa e filtros -->
<div class="card triturador-toolbar">
    <form method="GET" action="index.php" class="barra-filtros" role="search">
        <input type="hidden" name="controller" value="triturador">
        <input type="hidden" name="method" value="triturador">

        <input type="search" name="busca" class="filtro-busca" placeholder="Buscar por título, descrição ou álbum"
               aria-label="Pesquisar itens excluídos" value="<?= htmlspecialchars($filtros['busca'] ?? '') ?>">

        <select name="tipo" aria-label="Tipo de item">
            <option value="" <?= ($filtros['tipo'] ?? '') === '' ? 'selected' : '' ?>>Todos os itens</option>
            <option value="tarefa" <?= ($filtros['tipo'] ?? '') === 'tarefa' ? 'selected' : '' ?>>Apenas tarefas</option>
            <option value="foto" <?= ($filtros['tipo'] ?? '') === 'foto' ? 'selected' : '' ?>>Apenas fotos</option>
        </select>

        <select name="ordem" aria-label="Ordem da lista">
            <option value="recente" <?= ($filtros['ordem'] ?? 'recente') === 'recente' ? 'selected' : '' ?>>Excluídos recentemente</option>
            <option value="antigo" <?= ($filtros['ordem'] ?? '') === 'antigo' ? 'selected' : '' ?>>Excluídos há mais tempo</option>
            <option value="nome" <?= ($filtros['ordem'] ?? '') === 'nome' ? 'selected' : '' ?>>Ordem alfabética</option>
        </select>

        <button type="submit">Pesquisar</button>
        <a class="btn-padrao" href="index.php?controller=triturador&method=triturador">Limpar</a>
    </form>

    <?php if (!empty($itens)): ?>
        <form method="POST" action="index.php?controller=triturador&method=esvaziar" data-confirmar="modal-esvaziar">
            <button type="submit" class="btn-perigo">
                <i class="bi bi-fire"></i> Esvaziar triturador
            </button>
        </form>
    <?php endif; ?>
</div>

<?php if (empty($itens)): ?>
    <div class="card estado-vazio">
        <i class="bi bi-recycle"></i>
        <h2 class="titulo-secao">O triturador está vazio</h2>
        <p>Itens excluídos em Minhas Tarefas ou Meu Espaço aparecerão aqui para restauração ou exclusão definitiva.</p>
    </div>
<?php else: ?>
    <div class="card triturador-lista">
        <?php foreach ($itens as $item): ?>
            <div class="triturador-item">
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
                            <span class="badge <?= $item['tipo_item'] === 'foto' ? 'badge-roxo' : 'badge-azul' ?>">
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
                        <button type="submit" title="Restaurar para o local original">
                            <i class="bi bi-arrow-counterclockwise"></i> Restaurar
                        </button>
                    </form>

                    <form method="POST" action="index.php?controller=triturador&method=triturar" data-confirmar="modal-triturar">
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

<!-- Modais de confirmação (copiados para o modal do layout pelo script.js) -->
<template id="modal-esvaziar">
    <?php
    $tituloModal = 'Esvaziar o triturador?';
    $textoModal = 'Todos os itens serão excluídos definitivamente. Esta ação não pode ser desfeita.';
    $rotuloConfirmar = 'Triturar tudo';
    require __DIR__ . '/../partials/confirmacaoModal.php';
    ?>
</template>
<template id="modal-triturar">
    <?php
    $tituloModal = 'Triturar este item?';
    $textoModal = 'O item será excluído definitivamente e não poderá ser recuperado.';
    $rotuloConfirmar = 'Triturar';
    require __DIR__ . '/../partials/confirmacaoModal.php';
    ?>
</template>
