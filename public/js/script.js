/* ==========================================================================
   SCRIPT PRINCIPAL — ORGANIZADOR MVC (2-DO-IT)
   ==========================================================================
   ÍNDICE:
   01. Modais de Tarefas (abrir, ver, editar, apagar)
   02. Modal de Exclusão de Conta
   Toasts (retorno das ações)
   Confirmação de formulários (Meu espaço, Triturador)
   Visualizador de fotos (Meu espaço)
   Board de tarefas (Meu board)
   03. Menu Lateral & Navegação
   04. Delegação Global de Eventos (input, click, submit)
   05. Inicialização da Página (DOMContentLoaded)
       5.1 Sessão expirada & paginação
       5.2 Tooltip do menu lateral recolhido
       5.3 Navegação por âncoras (Estatísticas)
       5.4 Definições (seções, excluir conta, saudação)
   ========================================================================== */

/* ==========================================================================
   01. Modais de Tarefas
   ========================================================================== */

/** Botão X do canto do modal. */
const BOTAO_FECHAR_MODAL = '<span onclick="fecharModal()" class="modal-fechar">X</span>';

/**
 * Fecha o modal. Se o conteúdo atual for uma confirmação de sucesso
 * (data-recarregar), recarrega a página para atualizar os dados.
 */
function fecharModal() {
  if (aplicandoTema) return; // não fecha enquanto o tema está sendo aplicado

  // Se a troca de tema não foi confirmada, o dropdown volta ao tema atual
  const selectTema = document.getElementById('tema');
  if (selectTema) selectTema.value = selectTema.dataset.temaAtual;

  document.getElementById('overlay').classList.remove('aberto');
  if (document.querySelector('#modalContent [data-recarregar]')) {
    location.reload();
  }
}

/** Abre o modal de criação de nova tarefa via fetch. */
function abrirModal() {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('aberto');

  const modal = document.getElementById('modalContent');
  modal.innerHTML = BOTAO_FECHAR_MODAL;

  fetch('index.php?controller=novaTarefa&method=novaTarefa', {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(response => response.text())
    .then(html => {
      modal.innerHTML += html;
    })
    .catch(() => {
      modal.innerHTML += "<p class='msg-erro'>Erro ao carregar conteúdo.</p>";
    });

  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

/** Abre o modal de detalhes de uma tarefa específica. */
function abrirModalVer(taskId) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('aberto');
  const modal = document.getElementById('modalContent');
  modal.innerHTML = BOTAO_FECHAR_MODAL;

  fetch('index.php?controller=tarefa&method=detalhesTarefa&task_id=' + taskId, {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(response => response.text())
    .then(html => { modal.innerHTML += html; })
    .catch(() => { modal.innerHTML += "<p class='msg-erro'>Erro ao carregar detalhes da tarefa.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

/** Abre o modal de edição de uma tarefa específica. */
function abrirModalEditar(taskId) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('aberto');
  const modal = document.getElementById('modalContent');
  modal.innerHTML = BOTAO_FECHAR_MODAL;

  fetch('index.php?controller=tarefa&method=editarTarefa&task_id=' + taskId, {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(response => response.text())
    .then(html => { modal.innerHTML += html; })
    .catch(() => { modal.innerHTML += "<p class='msg-erro'>Erro ao carregar edição da tarefa.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

/** Abre o modal de confirmação para apagar uma tarefa. */
function abrirModalApagar(taskId) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('aberto');
  const modal = document.getElementById('modalContent');
  modal.innerHTML = '';

  fetch('index.php?controller=tarefa&method=confirmarApagarTarefa&task_id=' + encodeURIComponent(taskId), {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(response => response.text())
    .then(html => { modal.innerHTML = html; })
    .catch(() => { modal.innerHTML = "<p class='msg-erro'>Erro ao carregar a confirmação.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

/** Envia a exclusão da tarefa e exibe o resultado no próprio modal. */
function confirmarApagar(taskId) {
  const modal = document.getElementById('modalContent');

  fetch('index.php?controller=tarefa&method=apagarTarefa', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: 'task_id=' + encodeURIComponent(taskId)
  })
    .then(response => response.text())
    .then(html => { modal.innerHTML = html; })
    .catch(() => { fecharModal(); mostrarToast('Erro ao apagar tarefa.', 'erro'); });
}

/* ==========================================================================
   02. Modal de Exclusão de Conta
   ========================================================================== */

/** Abre o modal de confirmação para apagar a conta (menu de Definições). */
function abrirModalApagarConta() {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('aberto');
  const modal = document.getElementById('modalContent');
  modal.innerHTML = '';

  fetch('index.php?controller=definicoes&method=apagarConta', {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(response => response.text())
    .then(html => {
      modal.innerHTML = html;
      const campo = document.getElementById('confirmaApagarConta');
      if (campo) campo.focus();
    })
    .catch(() => { modal.innerHTML = "<p class='msg-erro'>Erro ao carregar a confirmação.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

/** Confere se o texto digitado é exatamente a palavra definida em data-palavra. */
function palavraApagarContaConfere() {
  const campo = document.getElementById('confirmaApagarConta');
  if (!campo) return false;
  return campo.value.trim() === campo.dataset.palavra;
}

/** Habilita o botão Apagar somente quando a palavra digitada confere. */
function verificarConfirmacaoApagarConta() {
  document.getElementById('btnConfirmarApagarConta').disabled = !palavraApagarContaConfere();
}

/** Envia a exclusão por POST; volta ao login se der certo ou mostra o erro em toast. */
function confirmarApagarConta() {
  if (!palavraApagarContaConfere()) return;

  const botao = document.getElementById('btnConfirmarApagarConta');
  botao.disabled = true; // evita envio duplicado

  const dados = new FormData();
  dados.append('palavra', document.getElementById('confirmaApagarConta').value.trim());

  fetch('index.php?controller=usuario&method=apagarContaConfirmada', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: dados
  })
    .then(response => response.json())
    .then(resposta => {
      if (!resposta.ok) throw new Error(resposta.mensagem);
      window.location.replace('index.php?controller=auth&method=login');
    })
    .catch(erro => {
      mostrarToast(erro instanceof SyntaxError || erro instanceof TypeError
        ? 'Não foi possível apagar a conta. Recarregue a página e tente novamente.'
        : erro.message, 'erro');
      botao.disabled = false;
    });
}

/* ==========================================================================
   Modal de Troca de Tema
   ========================================================================== */

let aplicandoTema = false;

/** Abre o modal que pergunta se o tema escolhido deve ser aplicado. */
function abrirModalTema(tema) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('aberto');
  const modal = document.getElementById('modalContent');
  modal.innerHTML = '';

  fetch('index.php?controller=definicoes&method=confirmarTema&tema=' + encodeURIComponent(tema), {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(response => response.text())
    .then(html => { modal.innerHTML = html; })
    .catch(() => { modal.innerHTML = BOTAO_FECHAR_MODAL + "<p class='msg-erro'>Erro ao carregar a confirmação.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

/** Salva o tema, exibe um loading (mínimo de 1,5 s) e troca o href da folha de estilos. */
function aplicarTema(tema) {
  const modal = document.getElementById('modalContent');
  aplicandoTema = true;
  modal.innerHTML = "<div class='tema-carregando' role='status'><div class='spinner'></div><span>Aplicando tema...</span></div>";

  const dados = new FormData();
  dados.append('tema', tema);

  const salvar = fetch('index.php?controller=definicoes&method=salvarTema', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: dados
  }).then(response => response.json());

  const espera = new Promise(resolve => setTimeout(resolve, 1500)); // serviço simulado

  Promise.all([salvar, espera])
    .then(([resposta]) => {
      if (!resposta.ok) throw new Error('Tema não salvo');

      // Carrega o novo CSS antes de remover o antigo, para a página não piscar sem estilo
      const atual = document.getElementById('folha-tema');
      const nova = atual.cloneNode();
      nova.href = 'public/css/' + resposta.arquivo;
      nova.onload = () => {
        atual.remove();
        const temaAnterior = document.getElementById('tema').dataset.temaAtual;
        document.getElementById('tema').dataset.temaAtual = tema;
        aplicandoTema = false;
        fecharModal();
        // O Win-98 monta a aba "Zona de perigo" no servidor: ao entrar ou sair dele, recarrega
        if (tema === 'win-98' || temaAnterior === 'win-98') window.location.reload();
      };
      nova.onerror = () => { nova.remove(); falhaTema(); };
      atual.after(nova);
    })
    .catch(falhaTema);
}

/** Libera o modal, fecha-o e informa o erro. */
function falhaTema() {
  aplicandoTema = false;
  fecharModal();
  mostrarToast('Não foi possível aplicar o tema.', 'erro');
}

/* ==========================================================================
   Toasts (retorno das ações)
   ========================================================================== */

const ICONES_TOAST = {
  sucesso: 'bi-check-circle',
  erro: 'bi-x-circle',
  aviso: 'bi-exclamation-triangle-fill',
  info: 'bi-info-circle-fill'
};

/** Mostra um toast no topo. Erro fica até ser fechado; os demais somem quando a barra termina. */
function mostrarToast(texto, tipo = 'sucesso') {
  const area = document.getElementById('toasts');
  if (!area || !texto) return null;

  const toast = document.createElement('div');
  toast.className = 'toast toast-' + tipo;
  toast.setAttribute('role', tipo === 'erro' ? 'alert' : 'status');
  toast.innerHTML = '<span class="toast-icone"><i class="bi ' + ICONES_TOAST[tipo] + '"></i></span>' +
    '<span class="toast-texto"></span>' +
    '<button type="button" class="toast-fechar" aria-label="Fechar aviso">&times;</button>';
  toast.querySelector('.toast-texto').textContent = texto;
  toast.querySelector('.toast-fechar').addEventListener('click', () => toast.remove());

  if (tipo !== 'erro') {
    const barra = document.createElement('span');
    barra.className = 'toast-barra';
    barra.addEventListener('animationend', () => toast.remove());
    toast.appendChild(barra);
  }

  area.appendChild(toast);
  return toast;
}

/** Transforma em toast os avisos que as views entregam em elementos [data-toast]. */
function processarToasts(raiz) {
  raiz.querySelectorAll('[data-toast]').forEach(aviso => {
    const { toast, recarregar, fechaModal } = aviso.dataset;
    const texto = aviso.textContent.trim();
    aviso.remove();

    if (recarregar) { // a página será atualizada: o toast aparece depois
      sessionStorage.setItem('toast', JSON.stringify({ texto, tipo: toast }));
      location.reload();
      return;
    }
    if (fechaModal) fecharModal();
    mostrarToast(texto, toast);
  });
}

document.addEventListener('DOMContentLoaded', function() {
  const guardado = sessionStorage.getItem('toast');
  if (guardado) {
    sessionStorage.removeItem('toast');
    const { texto, tipo } = JSON.parse(guardado);
    mostrarToast(texto, tipo);
  }
  processarToasts(document.body);

  // Respostas carregadas dentro do modal também podem trazer avisos
  const modal = document.getElementById('modalContent');
  if (modal) new MutationObserver(() => processarToasts(modal)).observe(modal, { childList: true });
});

/* ==========================================================================
   Confirmação de formulários (Meu espaço, Triturador)
   ========================================================================== */

/** Formulário que aguarda a resposta do modal de confirmação. */
let formPendente = null;

/** Abre o modal com o conteúdo do <template> indicado em data-confirmar. */
function abrirModalConfirmacao(form) {
  const molde = document.getElementById(form.dataset.confirmar);
  if (!molde) return;
  formPendente = form;

  const overlay = document.getElementById('overlay');
  document.getElementById('modalContent').replaceChildren(molde.content.cloneNode(true));
  overlay.classList.add('aberto');
  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

/** Envia o formulário confirmado. form.submit() não dispara o evento submit de novo. */
function confirmarEnvio(botao) {
  if (!formPendente) return;
  botao.disabled = true; // evita envio duplicado
  formPendente.submit();
}

/* ==========================================================================
   Visualizador de fotos (Meu espaço)
   ========================================================================== */

let indiceFoto = 0;

/** Fotos do álbum aberto, lidas das miniaturas da página. */
function fotosDoAlbum() {
  return Array.from(document.querySelectorAll('[data-acao="abrir-foto"]'));
}

/** Preenche o modal com a foto da posição indicada (a lista é circular). */
function mostrarFoto(indice) {
  const fotos = fotosDoAlbum();
  if (!fotos.length) return;
  indiceFoto = (indice + fotos.length) % fotos.length;

  const foto = fotos[indiceFoto];
  const imagem = document.getElementById('foto-imagem');
  imagem.src = foto.querySelector('img').src;
  imagem.alt = foto.dataset.titulo;
  document.getElementById('foto-titulo').textContent = foto.dataset.titulo;
  document.getElementById('foto-contador').textContent = (indiceFoto + 1) + ' / ' + fotos.length;
}

/** Abre o modal do site com a foto escolhida. */
function abrirModalFoto(indice) {
  const overlay = document.getElementById('overlay');
  const molde = document.getElementById('modal-foto');
  document.getElementById('modalContent').replaceChildren(molde.content.cloneNode(true));
  overlay.classList.add('aberto');
  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
  mostrarFoto(indice);
}

// Teclado com a foto aberta: Esc fecha, setas trocam de foto
document.addEventListener('keydown', function(e) {
  if (!document.querySelector('#overlay.aberto .modal-foto')) return;
  if (e.key === 'Escape') fecharModal();
  if (e.key === 'ArrowLeft') mostrarFoto(indiceFoto - 1);
  if (e.key === 'ArrowRight') mostrarFoto(indiceFoto + 1);
});

/* ==========================================================================
   Board de tarefas (Minhas tarefas > Meu board)
   ========================================================================== */

/** Card que está sendo arrastado. */
let cardArrastado = null;

/** Coluna que aceita o card arrastado, a partir do elemento sob o ponteiro. */
function colunaDestino(elemento) {
  const coluna = elemento.closest ? elemento.closest('.board-coluna[data-status]') : null;
  return coluna && !coluna.contains(cardArrastado) ? coluna : null;
}

function atualizarTotaisBoard() {
  document.querySelectorAll('.board-coluna').forEach(coluna => {
    coluna.querySelector('.board-total').textContent = coluna.querySelectorAll('.board-card').length;
  });
}

function limparDestaqueBoard() {
  document.querySelectorAll('.board-coluna.destino').forEach(c => c.classList.remove('destino'));
}

/** Move o card na tela e grava o novo status; se falhar, o card volta para onde estava. */
function moverCard(card, coluna) {
  const origem = card.parentElement;
  coluna.querySelector('.board-lista').appendChild(card);
  atualizarTotaisBoard();
  card.draggable = false; // evita mover de novo antes da resposta

  const dados = new FormData();
  dados.append('task_id', card.dataset.taskId);
  dados.append('status', coluna.dataset.status);

  fetch('index.php?controller=tarefa&method=atualizarStatus', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: dados
  })
    .then(response => response.text())
    .then(texto => {
      let resposta;
      try {
        resposta = JSON.parse(texto);
      } catch (erro) {
        // Resposta que não é JSON (ex.: aviso ou erro do PHP): mostra o começo dela
        const limpo = new DOMParser().parseFromString(texto, 'text/html').body.textContent.trim();
        throw new Error('Resposta inesperada do servidor: ' + limpo.slice(0, 200));
      }
      if (!resposta.ok) throw new Error(resposta.mensagem);
    })
    .catch(erro => {
      origem.appendChild(card);
      atualizarTotaisBoard();
      mostrarToast('Não foi possível mudar o status. ' + erro.message, 'erro');
    })
    .finally(() => { card.draggable = true; });
}

document.addEventListener('dragstart', function(e) {
  cardArrastado = e.target.closest ? e.target.closest('.board-card') : null;
  if (!cardArrastado) return;
  e.dataTransfer.effectAllowed = 'move';
  e.dataTransfer.setData('text/plain', cardArrastado.dataset.taskId);
  cardArrastado.classList.add('arrastando');
});

document.addEventListener('dragover', function(e) {
  if (!cardArrastado) return;
  const coluna = colunaDestino(e.target);
  limparDestaqueBoard();
  if (!coluna) return;
  e.preventDefault(); // libera o "soltar"
  coluna.classList.add('destino');
});

document.addEventListener('drop', function(e) {
  if (!cardArrastado) return;
  const coluna = colunaDestino(e.target);
  if (!coluna) return;
  e.preventDefault();
  moverCard(cardArrastado, coluna);
});

document.addEventListener('dragend', function() {
  if (cardArrastado) cardArrastado.classList.remove('arrastando');
  cardArrastado = null;
  limparDestaqueBoard();
});

/* ==========================================================================
   03. Menu Lateral & Navegação
   ========================================================================== */

/** Oculta o tooltip flutuante do menu lateral. */
function ocultarTooltipMenu() {
  const tooltip = document.querySelector(".menu-tooltip");
  if (tooltip) {
    tooltip.classList.remove("visivel", "perigo");
  }
}

/** Alterna o estado expandido/retraído do menu lateral retrátil. */
function toggleMenu() {
  const menu = document.querySelector(".menu-lateral-slide");
  if (!menu) return;
  const estaRetraido = menu.classList.contains("retraido");
  ocultarTooltipMenu();

  if (estaRetraido) {
    menu.classList.add("expandindo");
    menu.classList.remove("retraido");

    menu.addEventListener("transitionend", function aoTerminarExpandir(e) {
      if (e.propertyName === "width") {
        menu.removeEventListener("transitionend", aoTerminarExpandir);
        const spans = menu.querySelectorAll("a span");
        spans.forEach(span => { span.classList.add('opacidade-zero'); });
        menu.classList.remove("expandindo");
        requestAnimationFrame(() => {
          requestAnimationFrame(() => {
            spans.forEach(span => { span.classList.remove('opacidade-zero'); });
          });
        });
      }
    });
  } else {
    menu.classList.remove("expandindo");
    menu.classList.add("retraido");
  }
}

/* ==========================================================================
   04. Delegação Global de Eventos (input, click, submit)
   ========================================================================== */

document.addEventListener('input', function(e) {
  if (e.target.id === 'confirmaApagarConta') {
    verificarConfirmacaoApagarConta();
  }
});

document.addEventListener('click', function(e) {
  if (e.target.closest('[data-sem-acao="1"]')) {
    e.preventDefault();
    return;
  }
  if (e.target.closest('[data-fechar-modal]')) {
    fecharModal();
    return;
  }

  const acaoEl = e.target.closest('[data-acao]');
  if (acaoEl) {
    const acao = acaoEl.dataset.acao;
    if (acao === 'aplicar-tema') {
      aplicarTema(acaoEl.dataset.tema);
      return;
    }
    if (acao === 'confirmar-envio') {
      confirmarEnvio(acaoEl);
      return;
    }
    if (acao === 'abrir-foto') {
      abrirModalFoto(Number(acaoEl.dataset.indice));
      return;
    }
    if (acao === 'foto-anterior') {
      mostrarFoto(indiceFoto - 1);
      return;
    }
    if (acao === 'foto-proxima') {
      mostrarFoto(indiceFoto + 1);
      return;
    }
    if (acao === 'alternar-renomear-album') {
      document.getElementById('form-renomear-album').classList.toggle('oculto');
      return;
    }
    if (acao === 'toggle-menu') {
      toggleMenu();
      return;
    }
    if (acao === 'abrir-modal-nova-tarefa') {
      e.preventDefault();
      abrirModal();
      return;
    }
    if (acao === 'ver-tarefa') {
      abrirModalVer(acaoEl.dataset.taskId);
      return;
    }
    if (acao === 'editar-tarefa') {
      abrirModalEditar(acaoEl.dataset.taskId);
      return;
    }
    if (acao === 'apagar-tarefa') {
      abrirModalApagar(acaoEl.dataset.taskId);
      return;
    }
    if (acao === 'confirmar-apagar-tarefa') {
      confirmarApagar(acaoEl.dataset.taskId);
      return;
    }
  }

  if (e.target.closest('#btnConfirmarApagarConta')) {
    confirmarApagarConta();
  }
});

/** Envio dos formulários dentro de modais (Nova tarefa, Editar tarefa) via fetch. */
document.addEventListener('submit', function(e) {
  const form = e.target;
  // Ações que pedem confirmação abrem o modal antes do envio
  if (form.dataset.confirmar) {
    e.preventDefault();
    abrirModalConfirmacao(form);
    return;
  }
  if (!form.closest('#modalContent')) return;
  e.preventDefault();

  const modal = document.getElementById('modalContent');

  fetch(form.action, {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: new FormData(form)
  })
    .then(response => response.text())
    .then(html => { modal.innerHTML = BOTAO_FECHAR_MODAL + html; })
    .catch(() => mostrarToast('Erro ao enviar o formulário.', 'erro'));
});

/* ==========================================================================
   05. Inicialização da Página (DOMContentLoaded)
   ========================================================================== */

document.addEventListener("DOMContentLoaded", function() {
  /* --- 5.1 Sessão expirada & paginação --- */
  if (document.querySelector(".login-wrapper[data-sessao-expirada='1']")) {
    alert("Sua sessão expirou por inatividade. Faça login novamente.");
  }

  // Filtros de Minhas tarefas: ao escolher uma opção, a lista já é filtrada
  document.querySelectorAll('.barra-filtros select').forEach(select => {
    select.addEventListener('change', () => select.form.submit());
  });

  const selectPorPagina = document.querySelector('[data-acao="mudar-por-pagina"]');
  if (selectPorPagina) {
    selectPorPagina.addEventListener('change', function() {
      const porPagina = encodeURIComponent(this.value);
      const url = new URL(window.location.href); // mantém filtros e ordenação
      url.searchParams.set('pagina', 1);
      url.searchParams.set('por_pagina', porPagina);
      window.location.href = url;
    });
  }

  /* --- 5.2 Tooltip do menu lateral recolhido --- */
  const menuLateral = document.querySelector(".menu-lateral-slide");
  if (menuLateral) {
    const tooltip = document.createElement("div");
    tooltip.className = "menu-tooltip";
    tooltip.setAttribute("role", "tooltip");
    document.body.appendChild(tooltip);

    const listaMenu = menuLateral.querySelector("ul");
    const linksMenu = menuLateral.querySelectorAll("ul li a");

    function mostrarTooltip(link) {
      if (!menuLateral.classList.contains("retraido") || menuLateral.classList.contains("expandindo")) {
        return;
      }
      const textoEl = link.querySelector("span");
      const texto = textoEl ? textoEl.textContent.trim() : "";
      if (!texto) return;

      const rect = link.getBoundingClientRect();
      tooltip.textContent = texto;
      tooltip.style.top = (rect.top + rect.height / 2) + "px";
      tooltip.style.left = (rect.right + 14) + "px";
      tooltip.classList.toggle("perigo", link.closest("li")?.classList.contains("menu-item-sair") || false);
      tooltip.classList.add("visivel");
    }

    linksMenu.forEach(link => {
      link.addEventListener("mouseenter", () => mostrarTooltip(link));
      link.addEventListener("focus", () => mostrarTooltip(link));
      link.addEventListener("mouseleave", ocultarTooltipMenu);
      link.addEventListener("blur", ocultarTooltipMenu);
    });

    if (listaMenu) {
      listaMenu.addEventListener("scroll", ocultarTooltipMenu);
    }
  }

  /* --- 5.3 Navegação por âncoras (Estatísticas) --- */
  document.querySelectorAll(".menu-secoes").forEach(menuSecoes => {
    if (menuSecoes.querySelector("[data-secao]")) return;

    const links = Array.from(menuSecoes.querySelectorAll('a[href^="#"]'));
    if (!links.length) return;

    const secoes = links
      .map(link => ({ link, alvo: document.querySelector(link.getAttribute("href")) }))
      .filter(item => item.alvo);

    function definirAtivo(linkAlvo) {
      links.forEach(l => l.classList.toggle("ativo", l === linkAlvo));
    }

    const inicial = secoes.find(s => "#" + s.alvo.id === window.location.hash)?.link || links[0];
    definirAtivo(inicial);

    links.forEach(link => {
      link.addEventListener("click", () => definirAtivo(link));
    });

    if (secoes.length) {
      window.addEventListener("scroll", () => {
        const noFim = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;
        if (noFim) {
          definirAtivo(secoes[secoes.length - 1].link);
          return;
        }
        let atual = secoes[0].link;
        for (const item of secoes) {
          if (item.alvo.getBoundingClientRect().top <= 140) {
            atual = item.link;
          }
        }
        definirAtivo(atual);
      }, { passive: true });
    }
  });

  /* --- 5.4 Definições (seções, excluir conta, saudação) --- */
  function mostrarSecao(qual) {
    document.querySelectorAll('.conteudo-secoes > section').forEach(function(secao) {
      secao.classList.toggle('oculto', secao.id !== qual);
    });

    document.querySelectorAll('.menu-secoes a').forEach(function(link) {
      link.classList.toggle('ativo', link.dataset.secao === qual);
    });
  }

  document.querySelectorAll('.menu-secoes a[data-secao]').forEach(function(link) {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      mostrarSecao(link.dataset.secao);
    });
  });

  const linkApagarConta = document.querySelector('[data-acao="abrir-modal-apagar-conta"]');
  if (linkApagarConta) {
    linkApagarConta.addEventListener('click', function(e) {
      e.preventDefault();
      abrirModalApagarConta();
    });
  }

  const btnSalvarSenha = document.getElementById('btnSalvarSenha');
  if (btnSalvarSenha) {
    const ids = ['senhaAtual', 'novaSenha', 'confirmarSenha'];
    const campos = ids.map(id => document.getElementById(id));

    function salvarSenha() {
      if (btnSalvarSenha.disabled) return;
      btnSalvarSenha.disabled = true; // evita envio duplicado

      const dados = new FormData();
      campos.forEach(campo => dados.append(campo.id, campo.value));

      fetch('index.php?controller=definicoes&method=salvarSenha', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: dados
      })
        .then(response => response.json())
        .then(resposta => {
          mostrarToast(resposta.mensagem, resposta.ok ? 'sucesso' : 'erro');
          if (resposta.ok) campos.forEach(campo => { campo.value = ''; });
        })
        .catch(() => mostrarToast('Não foi possível alterar a senha. Recarregue a página e tente novamente.', 'erro'))
        .finally(() => { btnSalvarSenha.disabled = false; });
    }

    btnSalvarSenha.addEventListener('click', salvarSenha);
    campos.forEach(campo => campo.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        salvarSenha();
      }
    }));
  }

  const selectTema = document.getElementById('tema');
  if (selectTema) {
    selectTema.addEventListener('change', function() {
      abrirModalTema(this.value);
    });
  }

  // Estoque de saudações baixo: pede o próximo lote em segundo plano
  if (document.querySelector('[data-repor-saudacoes]')) {
    fetch('index.php?controller=definicoes&method=reporSaudacoes', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).catch(() => {});
  }

  const toggleDinamica = document.getElementById('toggleSaudacaoDinamica');
  if (toggleDinamica) {
    toggleDinamica.addEventListener('change', function() {
      const personalizada = document.getElementById('toggleSaudacaoPersonalizada');
      const texto = document.getElementById('inputSaudacaoPersonalizada');

      if (this.checked && personalizada) { // só uma saudação vale por vez
        personalizada.checked = false;
        texto.disabled = true;
      }
      const carregando = this.checked ? mostrarToast('Carregando saudações...', 'info') : null;

      const dados = new FormData();
      dados.append('ativa', this.checked ? '1' : '0');
      fetch('index.php?controller=definicoes&method=salvarDinamica', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: dados
      })
        .then(response => response.json())
        .then(resposta => {
          if (carregando && resposta.mensagem) carregando.remove(); // o aviso substitui o "Carregando"
          mostrarToast(resposta.mensagem, resposta.ok ? 'aviso' : 'erro');
        })
        .catch(() => mostrarToast('Não foi possível salvar. Recarregue a página e tente novamente.', 'erro'));
    });
  }

  const togglePersonalizada = document.getElementById('toggleSaudacaoPersonalizada');
  const inputSaudacao = document.getElementById('inputSaudacaoPersonalizada');
  if (togglePersonalizada && inputSaudacao) {
    function atualizarInputSaudacao() {
      inputSaudacao.disabled = !togglePersonalizada.checked;
    }

    function salvarSaudacaoPersonalizada() {
      const texto = inputSaudacao.value.trim() || 'Bonjour';
      if (!inputSaudacao.value.trim()) {
        inputSaudacao.value = 'Bonjour';
      }

      const dados = new FormData();
      dados.append('ativa', togglePersonalizada.checked ? '1' : '0');
      dados.append('texto', texto);

      fetch('index.php?controller=definicoes&method=salvarSaudacao', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: dados
      });
    }

    togglePersonalizada.addEventListener('change', function() {
      if (this.checked && toggleDinamica) toggleDinamica.checked = false;
      atualizarInputSaudacao();
      salvarSaudacaoPersonalizada();
    });

    inputSaudacao.addEventListener('change', salvarSaudacaoPersonalizada);
    inputSaudacao.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        inputSaudacao.blur();
      }
    });

    atualizarInputSaudacao();
  }
});
