<link rel="icon" type="image/png" href="public/img/favicon-2-do-it.png" />


<!-- Card principal -->
<div class="card-headers">
    <h1>Definições</h1>
    <p>Nesta seção, você pode ajustar as preferências da sua conta e da aplicação.</p>
</div>

<!-- Breadcrumb -->
<div class="breadcrumbs">
    <p class="breadcrumbs-p">
        <a class="breadcrumbs-a" href="index.php?controller=home&method=index">
            Home
        </a> &gt; Definições
    </p>
</div>

<!-- Área de definições: menu de seções ao lado + card da seção escolhida -->
<div class="layout-secoes">

    <!-- Menu das seções: cada link mostra o card correspondente -->
    <nav class="card menu-secoes">
        <p class="titulo-secao">Seções</p>
        <ul>
            <li><a href="#geral" class="ativo" data-secao="geral">Geral</a></li>
            <li><a href="#senha" data-secao="senha">Minha senha</a></li>
            <?php if ($temaAtivo === 'win-98'): ?>
                <!-- Win-98: o item vira a aba "Zona de perigo" (o botão que abre o modal fica dentro dela) -->
                <li><a href="#perigo" class="link-perigo" data-secao="perigo">Zona de perigo</a></li>
            <?php else: ?>
                <li><a href="#" class="link-perigo" data-acao="abrir-modal-apagar-conta">Apagar minha conta</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="conteudo-secoes">

        <!-- Seção Geral -->
        <section id="geral" class="card card-definicoes">
            <h2 class="titulo-secao">Configurações Gerais</h2>

            <!-- Tema -->
            <div class="campo-form">
                <label for="tema"><strong>Tema:</strong></label><br>
                <select id="tema" name="tema" class="input-config input-config-200" autocomplete="off"
                        data-tema-atual="<?= htmlspecialchars($temaAtivo) ?>">
                    <?php
                    foreach ($rotulosTema as $valor => $rotulo):
                        $disponivel = in_array($valor, $temasDisponiveis, true);
                    ?>
                        <option value="<?= $valor ?>"<?= $valor === $temaAtivo ? ' selected' : '' ?><?= $disponivel ? '' : ' disabled' ?>>
                            <?= $rotulo ?><?= $disponivel ? '' : ' (em breve)' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Saudação dinâmica -->
            <div class="campo-form">
                <label class="label-toggle">
                    <span class="label-toggle-texto">Saudação dinâmica     </span>
                    <input type="checkbox" id="toggleSaudacaoDinamica" class="oculto"<?= !empty($saudacaoDinamica) ? ' checked' : '' ?>>
                    <span class="switch"></span>
                </label>
            </div>

            <!-- Aviso da saudação dinâmica (preenchido pelo script.js) -->
            <p id="msgSaudacao" class="msg-erro msg-erro-campo oculto" role="status"></p>

            <!-- Saudação personalizada -->
            <div class="campo-form-compacto">
                <label class="label-toggle">
                    <span class="label-toggle-texto">Saudação personalizada</span>
                    <input type="checkbox" id="toggleSaudacaoPersonalizada" class="oculto"<?= !empty($saudacaoAtiva) ? ' checked' : '' ?>>
                    <span class="switch"></span>
                </label>
            </div>

            <!-- Campo de texto da Saudação personalizada -->
            <div class="campo-form">
                <input type="text" id="inputSaudacaoPersonalizada" placeholder="Digite sua saudação personalizada"
                       value="<?= htmlspecialchars($saudacaoTexto ?? 'Bonjour') ?>"
                       <?= empty($saudacaoAtiva) ? 'disabled' : '' ?>
                       class="input-config">
            </div>
        </section>

        <!-- Seção Minha senha -->
        <section id="senha" class="card card-definicoes oculto">
            <h2 class="titulo-secao">Alterar Senha</h2>

            <!-- Resultado do envio (preenchido pelo script.js) -->
            <p id="msgSenha" class="msg-erro msg-erro-form oculto" role="alert"></p>

            <!-- Campo: Senha atual -->
            <div class="campo-form-medio">
                <label for="senhaAtual"><strong>Senha atual:</strong></label><br>
                <input type="password" id="senhaAtual" name="senhaAtual" class="input-config input-config-300" autocomplete="current-password">
            </div>

            <!-- Campo: Nova senha -->
            <div class="campo-form-medio">
                <label for="novaSenha"><strong>Nova senha:</strong></label><br>
                <input type="password" id="novaSenha" name="novaSenha" class="input-config input-config-300" autocomplete="new-password">
            </div>

            <!-- Campo: Confirmar nova senha -->
            <div class="campo-form">
                <label for="confirmarSenha"><strong>Confirmar nova senha:</strong></label><br>
                <input type="password" id="confirmarSenha" name="confirmarSenha" class="input-config input-config-300" autocomplete="new-password">
            </div>

            <button type="button" id="btnSalvarSenha">
                Salvar nova senha
            </button>
        </section>

        <?php if ($temaAtivo === 'win-98'): ?>
        <!-- Seção Zona de perigo (somente no tema Win-98) -->
        <section id="perigo" class="card card-definicoes oculto">
            <h2 class="titulo-secao">Zona de perigo</h2>

            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam.</p>

            <button type="button" class="btn-perigo" data-acao="abrir-modal-apagar-conta">
                Apagar minha conta
            </button>
        </section>
        <?php endif; ?>

    </div>
</div>
