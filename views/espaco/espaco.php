<?php
unset($_SESSION['espaco_sucesso'], $_SESSION['espaco_erro']);
?>

<div class="card-headers">
    <h1><i class="bi bi-card-image"></i> Meu espaço</h1>
</div>

<?php if (!empty($mensagemSucesso)): ?>
    <div class="alerta-tema" style="margin-bottom: 16px;">
        <i class="bi bi-check-circle"></i> <?= htmlspecialchars($mensagemSucesso) ?>
    </div>
<?php endif; ?>

<?php if (!empty($mensagemErro)): ?>
    <div class="alerta-tema alerta-tema-erro" style="margin-bottom: 16px;">
        <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($mensagemErro) ?>
    </div>
<?php endif; ?>

<?php if ($albumSelecionado === null): ?>
    <div class="card-interativo espaco-criar-album">
        <h3><i class="bi bi-folder-plus"></i> Criar novo álbum</h3>
        <form method="POST" action="index.php?controller=espaco&method=criarAlbum" class="espaco-form-inline">
            <input type="text" name="nome" placeholder="Nome do álbum (ex: Viagem 2026)" required maxlength="150">
            <input type="text" name="descricao" placeholder="Descrição opcional">
            <button type="submit" class="btn-padrao">
                <i class="bi bi-plus-lg"></i> Criar álbum
            </button>
        </form>
    </div>

    <?php if (empty($albuns)): ?>
        <div class="card-interativo triturador-vazio">
            <i class="bi bi-images"></i>
            <h3>Nenhum álbum criado ainda</h3>
            <p>Crie seu primeiro álbum acima para começar a guardar suas fotos!</p>
        </div>
    <?php else: ?>
        <div class="espaco-grid-albuns">
            <?php foreach ($albuns as $album): ?>
                <a href="index.php?controller=espaco&method=espaco&album=<?= (int) $album['ALB_ID'] ?>" class="card-interativo espaco-album-card">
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
    <?php endif; ?>

<?php else: ?>
    <div class="card-interativo espaco-album-header">
        <div class="espaco-album-header-top">
            <a href="index.php?controller=espaco&method=espaco" class="btn-outline">
                <i class="bi bi-arrow-left"></i> Voltar aos álbuns
            </a>
            <button type="button" class="btn-outline" onclick="document.getElementById('form-renomear-album').classList.toggle('oculto')">
                <i class="bi bi-pencil"></i> Renomear álbum
            </button>
            <form method="POST" action="index.php?controller=espaco&method=apagarAlbum" onsubmit="return confirm('Tem certeza que deseja apagar este álbum? As fotos dele serão enviadas para o Triturador de Papel.');" style="display:inline;">
                <input type="hidden" name="alb_id" value="<?= (int) $albumSelecionado['ALB_ID'] ?>">
                <button type="submit" class="btn-perigo">
                    <i class="bi bi-trash"></i> Apagar álbum
                </button>
            </form>
        </div>

        <h2 style="margin-top: 12px;"><?= htmlspecialchars($albumSelecionado['ALB_NOME']) ?></h2>
        <?php if (!empty($albumSelecionado['ALB_DESCRICAO'])): ?>
            <p style="opacity: 0.85; margin-top: 4px;"><?= htmlspecialchars($albumSelecionado['ALB_DESCRICAO']) ?></p>
        <?php endif; ?>

        <form id="form-renomear-album" method="POST" action="index.php?controller=espaco&method=renomearAlbum" class="espaco-form-inline oculto" style="margin-top: 14px;">
            <input type="hidden" name="alb_id" value="<?= (int) $albumSelecionado['ALB_ID'] ?>">
            <input type="text" name="nome" value="<?= htmlspecialchars($albumSelecionado['ALB_NOME']) ?>" required maxlength="150" placeholder="Novo nome do álbum">
            <input type="text" name="descricao" value="<?= htmlspecialchars($albumSelecionado['ALB_DESCRICAO'] ?? '') ?>" placeholder="Descrição">
            <button type="submit" class="btn-padrao">Salvar alterações</button>
        </form>
    </div>

    <div class="card-interativo espaco-upload-box">
        <h3><i class="bi bi-cloud-upload"></i> Enviar fotos para este álbum</h3>
        <form method="POST" action="index.php?controller=espaco&method=uploadFoto" enctype="multipart/form-data" class="espaco-form-inline">
            <input type="hidden" name="alb_id" value="<?= (int) $albumSelecionado['ALB_ID'] ?>">
            <input type="text" name="titulo" placeholder="Legenda opcional">
            <input type="file" name="fotos[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple required>
            <button type="submit" class="btn-padrao">
                <i class="bi bi-upload"></i> Enviar foto(s)
            </button>
        </form>
    </div>

    <?php if (empty($fotos)): ?>
        <div class="card-interativo triturador-vazio">
            <i class="bi bi-camera"></i>
            <h3>Este álbum ainda não tem fotos</h3>
            <p>Use o formulário acima para enviar suas imagens.</p>
        </div>
    <?php else: ?>
        <div class="espaco-grid-fotos">
            <?php foreach ($fotos as $idx => $foto): ?>
                <?php $src = "index.php?controller=espaco&method=verFoto&id=" . (int) $foto['FOTO_ID']; ?>
                <div class="card-interativo espaco-foto-card">
                    <button
                        type="button"
                        class="espaco-foto-link"
                        onclick="abrirLightbox(<?= (int) $idx ?>)"
                        title="Visualizar foto"
                    >
                        <img src="<?= $src ?>" alt="<?= htmlspecialchars($foto['FOTO_TITULO'] ?? 'Foto') ?>">
                    </button>
                    <div class="espaco-foto-rodape">
                        <span class="espaco-foto-titulo" title="<?= htmlspecialchars($foto['FOTO_TITULO'] ?? '') ?>">
                            <?= htmlspecialchars($foto['FOTO_TITULO'] ?: 'Sem legenda') ?>
                        </span>
                        <form method="POST" action="index.php?controller=espaco&method=apagarFoto" onsubmit="return confirm('Mover esta foto para o Triturador de Papel?');">
                            <input type="hidden" name="foto_id" value="<?= (int) $foto['FOTO_ID'] ?>">
                            <button type="submit" class="btn-perigo btn-icone" title="Mover para o triturador">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Lightbox / Carrossel de Fotos -->
        <div id="espaco-lightbox" class="espaco-lightbox oculto" role="dialog" aria-modal="true">
            <button type="button" class="lightbox-fechar" onclick="fecharLightbox()" title="Fechar (Esc)">
                <i class="bi bi-x-lg"></i>
            </button>
            <button type="button" class="lightbox-nav lightbox-prev" onclick="navegarLightbox(-1)" title="Anterior (←)">
                <i class="bi bi-chevron-left"></i>
            </button>
            <div class="lightbox-conteudo">
                <img id="lightbox-img" src="" alt="">
                <div class="lightbox-legenda">
                    <span id="lightbox-titulo"></span>
                    <span id="lightbox-contador"></span>
                </div>
            </div>
            <button type="button" class="lightbox-nav lightbox-next" onclick="navegarLightbox(1)" title="Próxima (→)">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>

        <script>
            const fotosAlbum = <?= json_encode(array_map(function ($f) {
                return [
                    'src' => 'index.php?controller=espaco&method=verFoto&id=' . (int) $f['FOTO_ID'],
                    'titulo' => $f['FOTO_TITULO'] ?: 'Sem legenda'
                ];
            }, $fotos), JSON_UNESCAPED_UNICODE) ?>;

            let indiceAtual = 0;

            function abrirLightbox(indice) {
                indiceAtual = indice;
                atualizarLightbox();
                document.getElementById('espaco-lightbox').classList.remove('oculto');
            }

            function fecharLightbox() {
                document.getElementById('espaco-lightbox').classList.add('oculto');
            }

            function navegarLightbox(direcao) {
                if (!fotosAlbum.length) return;
                indiceAtual = (indiceAtual + direcao + fotosAlbum.length) % fotosAlbum.length;
                atualizarLightbox();
            }

            function atualizarLightbox() {
                const foto = fotosAlbum[indiceAtual];
                document.getElementById('lightbox-img').src = foto.src;
                document.getElementById('lightbox-img').alt = foto.titulo;
                document.getElementById('lightbox-titulo').textContent = foto.titulo;
                document.getElementById('lightbox-contador').textContent = (indiceAtual + 1) + ' / ' + fotosAlbum.length;
            }

            document.addEventListener('keydown', function (e) {
                const lb = document.getElementById('espaco-lightbox');
                if (!lb || lb.classList.contains('oculto')) return;
                if (e.key === 'Escape') fecharLightbox();
                if (e.key === 'ArrowLeft') navegarLightbox(-1);
                if (e.key === 'ArrowRight') navegarLightbox(1);
            });
        </script>
    <?php endif; ?>
<?php endif; ?>
