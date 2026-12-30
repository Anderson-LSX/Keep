<!-- Card header -->
<div class="card-headers">
    <h1>Meu espaço</h1>
    <p>Organize suas fotos em álbuns.</p>
</div>

<!-- Breadcrumb -->
<div class="breadcrumbs">
    <p class="breadcrumbs-p">
        <a class="breadcrumbs-a" href="index.php?controller=home&method=index">Home</a> &gt;
        <?php if ($albumSelecionado === null): ?>
            Meu espaço
        <?php else: ?>
            <a class="breadcrumbs-a" href="index.php?controller=espaco&method=espaco">Meu espaço</a> &gt;
            <?= htmlspecialchars($albumSelecionado['ALB_NOME']) ?>
        <?php endif; ?>
    </p>
</div>

<!-- Retorno das ações (exibido como toast pelo script.js) -->
<?php if (!empty($mensagemSucesso)): ?>
    <span data-toast="sucesso" hidden><?= htmlspecialchars($mensagemSucesso) ?></span>
<?php endif; ?>
<?php if (!empty($mensagemErro)): ?>
    <span data-toast="erro" hidden><?= htmlspecialchars($mensagemErro) ?></span>
<?php endif; ?>

<?php if ($albumSelecionado === null): ?>
    <!-- Criar álbum -->
    <div class="card">
        <h2 class="titulo-secao">Criar novo álbum</h2>
        <form method="POST" action="index.php?controller=espaco&method=criarAlbum" class="barra-filtros">
            <input type="text" name="nome" placeholder="Nome do álbum (ex: Viagem 2026)" required maxlength="150">
            <input type="text" name="descricao" placeholder="Descrição opcional">
            <button type="submit">
                <i class="bi bi-plus-lg"></i> Criar álbum
            </button>
        </form>
    </div>

    <?php if (empty($albuns)): ?>
        <div class="card estado-vazio">
            <i class="bi bi-images"></i>
            <h2 class="titulo-secao">Nenhum álbum criado ainda</h2>
            <p>Crie seu primeiro álbum acima para começar a guardar suas fotos!</p>
        </div>
    <?php else: ?>
        <!-- Grade de álbuns -->
        <div class="card">
        <h2 class="titulo-secao">Álbuns</h2>
        <div class="espaco-grid-albuns">
            <?php foreach ($albuns as $album): ?>
                <a href="index.php?controller=espaco&method=espaco&album=<?= (int) $album['ALB_ID'] ?>" class="espaco-album-card">
                    <div class="espaco-album-capa">
                        <?php if (!empty($album['capa_id'])): ?>
                            <img src="index.php?controller=espaco&method=verFoto&id=<?= (int) $album['capa_id'] ?>" alt="<?= htmlspecialchars($album['ALB_NOME']) ?>">
                        <?php else: ?>
                            <div class="espaco-album-sem-capa">
                                <i class="bi bi-images"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="espaco-album-info">
                        <strong><?= htmlspecialchars($album['ALB_NOME']) ?></strong>
                        <span><?= (int) $album['total_fotos'] ?> foto(s)</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        </div>
    <?php endif; ?>

<?php else: ?>
    <!-- Dados e ações do álbum -->
    <div class="card">
        <h2 class="titulo-secao"><?= htmlspecialchars($albumSelecionado['ALB_NOME']) ?></h2>
        <?php if (!empty($albumSelecionado['ALB_DESCRICAO'])): ?>
            <p><?= htmlspecialchars($albumSelecionado['ALB_DESCRICAO']) ?></p>
        <?php endif; ?>

        <div class="espaco-album-header-top">
            <a href="index.php?controller=espaco&method=espaco" class="btn-padrao">
                <i class="bi bi-arrow-left"></i> Voltar aos álbuns
            </a>
            <button type="button" class="btn-outline" data-acao="alternar-renomear-album">
                <i class="bi bi-pencil"></i> Renomear álbum
            </button>
            <form method="POST" action="index.php?controller=espaco&method=apagarAlbum" data-confirmar="modal-apagar-album">
                <input type="hidden" name="alb_id" value="<?= (int) $albumSelecionado['ALB_ID'] ?>">
                <button type="submit" class="btn-perigo">
                    <i class="bi bi-trash"></i> Apagar álbum
                </button>
            </form>
        </div>

        <form id="form-renomear-album" method="POST" action="index.php?controller=espaco&method=renomearAlbum" class="barra-filtros espaco-renomear oculto">
            <input type="hidden" name="alb_id" value="<?= (int) $albumSelecionado['ALB_ID'] ?>">
            <input type="text" name="nome" value="<?= htmlspecialchars($albumSelecionado['ALB_NOME']) ?>" required maxlength="150" placeholder="Novo nome do álbum">
            <input type="text" name="descricao" value="<?= htmlspecialchars($albumSelecionado['ALB_DESCRICAO'] ?? '') ?>" placeholder="Descrição">
            <button type="submit">Salvar alterações</button>
        </form>
    </div>

    <!-- Envio de fotos -->
    <div class="card">
        <h2 class="titulo-secao">Enviar fotos para este álbum</h2>
        <form method="POST" action="index.php?controller=espaco&method=uploadFoto" enctype="multipart/form-data" class="barra-filtros">
            <input type="hidden" name="alb_id" value="<?= (int) $albumSelecionado['ALB_ID'] ?>">
            <input type="text" name="titulo" placeholder="Legenda opcional">
            <input type="file" name="fotos[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple required>
            <button type="submit">
                <i class="bi bi-upload"></i> Enviar foto(s)
            </button>
        </form>
    </div>

    <?php if (empty($fotos)): ?>
        <div class="card estado-vazio">
            <i class="bi bi-camera"></i>
            <h2 class="titulo-secao">Este álbum ainda não tem fotos</h2>
            <p>Use o formulário acima para enviar suas imagens.</p>
        </div>
    <?php else: ?>
        <!-- Grade de fotos -->
        <div class="card">
        <h2 class="titulo-secao">Fotos</h2>
        <div class="espaco-grid-fotos">
            <?php foreach ($fotos as $idx => $foto): ?>
                <?php $src = "index.php?controller=espaco&method=verFoto&id=" . (int) $foto['FOTO_ID']; ?>
                <div class="espaco-foto-card">
                    <button
                        type="button"
                        class="espaco-foto-link"
                        data-acao="abrir-foto"
                        data-indice="<?= (int) $idx ?>"
                        data-titulo="<?= htmlspecialchars($foto['FOTO_TITULO'] ?: 'Sem legenda') ?>"
                        title="Visualizar foto"
                    >
                        <img src="<?= $src ?>" alt="<?= htmlspecialchars($foto['FOTO_TITULO'] ?? 'Foto') ?>">
                    </button>
                    <div class="espaco-foto-rodape">
                        <span class="espaco-foto-titulo" title="<?= htmlspecialchars($foto['FOTO_TITULO'] ?? '') ?>">
                            <?= htmlspecialchars($foto['FOTO_TITULO'] ?: 'Sem legenda') ?>
                        </span>
                        <form method="POST" action="index.php?controller=espaco&method=apagarFoto" data-confirmar="modal-apagar-foto">
                            <input type="hidden" name="foto_id" value="<?= (int) $foto['FOTO_ID'] ?>">
                            <button type="submit" class="btn apagar" title="Mover para o triturador">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        </div>

        <!-- Visualizador de fotos (copiado para o modal do layout pelo script.js) -->
        <template id="modal-foto">
            <span class="modal-fechar" data-fechar-modal title="Fechar (Esc)">X</span>
            <div class="modal-form modal-foto">
                <h2 id="foto-titulo"></h2>
                <img id="foto-imagem" alt="">
                <div class="modal-foto-nav">
                    <button type="button" data-acao="foto-anterior" title="Anterior (←)"><i class="bi bi-chevron-left"></i> Anterior</button>
                    <span id="foto-contador"></span>
                    <button type="button" data-acao="foto-proxima" title="Próxima (→)">Próxima <i class="bi bi-chevron-right"></i></button>
                </div>
            </div>
        </template>
    <?php endif; ?>
<?php endif; ?>

<!-- Modais de confirmação (copiados para o modal do layout pelo script.js) -->
<template id="modal-apagar-album">
    <?php
    $tituloModal = 'Apagar este álbum?';
    $textoModal = 'As fotos dele serão enviadas para o Triturador de Papel.';
    $rotuloConfirmar = 'Apagar álbum';
    require __DIR__ . '/../partials/confirmacaoModal.php';
    ?>
</template>
<template id="modal-apagar-foto">
    <?php
    $tituloModal = 'Mover foto para o triturador?';
    $textoModal = 'A foto poderá ser restaurada depois no Triturador de Papel.';
    $rotuloConfirmar = 'Mover';
    require __DIR__ . '/../partials/confirmacaoModal.php';
    ?>
</template>
