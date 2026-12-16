/* Funções de modal */

// Botão X do canto do modal
const BOTAO_FECHAR_MODAL = '<span onclick="fecharModal()" class="modal-fechar">X</span>';

// Fecha o modal. Se o conteúdo atual for uma confirmação de sucesso (data-recarregar, vindo da view),
// recarrega a página para a lista e os cards mostrarem os dados atualizados.
function fecharModal() {
  document.getElementById('overlay').classList.remove('aberto');
  if (document.querySelector('#modalContent [data-recarregar]')) {
    location.reload();
  }
}

function abrirModal() {
  // Exibe overlay
  const overlay = document.getElementById('overlay');
  overlay.classList.add('aberto');

  // Limpa conteúdo anterior (evita duplicação)
  const modal = document.getElementById('modalContent');
  // Corrigido: X apenas fecha o modal, sem redirecionar
  modal.innerHTML = BOTAO_FECHAR_MODAL;

  // Carrega conteúdo da página via fetch
  fetch('index.php?controller=novaTarefa&method=novaTarefa', {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
  .then(response => response.text())
  .then(html => {
    modal.innerHTML += html;
  })
  .catch(err => {
    modal.innerHTML += "<p class='msg-erro'>Erro ao carregar conteúdo.</p>";
  });

  // Fecha ao clicar fora do card (overlay)
  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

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
    .catch(err => { modal.innerHTML += "<p class='msg-erro'>Erro ao carregar detalhes da tarefa.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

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
    .catch(err => { modal.innerHTML += "<p class='msg-erro'>Erro ao carregar edição da tarefa.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

/* Modal de confirmação para apagar uma tarefa (botão Apagar em Minhas tarefas) */
/* O HTML fica nas views tarefa/confirmarApagarTarefa.php e tarefa/apagarTarefa.php; aqui só carregamos e enviamos. */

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
    .catch(err => { modal.innerHTML = "<p class='msg-erro'>Erro ao carregar a confirmação.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

// Envia a exclusão e mostra o resultado (confirmação ou erro) no próprio modal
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
    .catch(err => { modal.innerHTML = "<p class='msg-erro'>Erro ao apagar tarefa.</p>"; });
}


/* Modal de confirmação para apagar a conta (aberto pelo menu de Definições) */
/* O HTML do modal fica na view views/definicoes/apagarConta.php; aqui só carregamos e controlamos o comportamento. */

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
    .catch(err => { modal.innerHTML = "<p class='msg-erro'>Erro ao carregar a confirmação.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) fecharModal(); };
}

// Confere se o texto digitado é exatamente a palavra definida pelo controller (lida do data-palavra da view)
function palavraApagarContaConfere() {
  const campo = document.getElementById('confirmaApagarConta');
  if (!campo) return false;
  return campo.value.trim() === campo.dataset.palavra;
}

// Habilita o botão Apagar somente quando a palavra digitada for exatamente a esperada
function verificarConfirmacaoApagarConta() {
  document.getElementById('btnConfirmarApagarConta').disabled = !palavraApagarContaConfere();
}

function confirmarApagarConta() {
  // Confere de novo antes de seguir (o botão desabilitado sozinho não é garantia)
  if (!palavraApagarContaConfere()) return;
  window.location.href = 'index.php?controller=usuario&method=apagarContaConfirmada';
}

// Delegação de eventos para elementos injetados dinamicamente nos modais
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

/* Envio dos formulários que estão dentro de um modal (Nova tarefa, Editar tarefa).
   O envio é feito via fetch e a resposta do controller (view salvar.php / atualizar.php)
   substitui o conteúdo do modal: o formulário com a mensagem de erro, ou a confirmação de sucesso. */
document.addEventListener('submit', function(e) {
  const form = e.target;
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
    .catch(err => { modal.insertAdjacentHTML('beforeend', "<p class='msg-erro'>Erro ao enviar o formulário.</p>"); });
});

function ocultarTooltipMenu() {
  const tooltip = document.querySelector(".menu-tooltip");
  if (tooltip) {
    tooltip.classList.remove("visivel", "perigo");
  }
}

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


function togglelogo() {
  const menu = document.querySelector(".logo-login");
  const estaRetraido = menu.classList.contains("mini");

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



/* Inicialização da página (executa quando o HTML termina de carregar) */
document.addEventListener("DOMContentLoaded", function() {
  /* Alerta de sessão expirada na tela de login */
  if (document.querySelector(".login-wrapper[data-sessao-expirada='1']")) {
    alert("Sua sessão expirou por inatividade. Faça login novamente.");
  }

  /* Tooltip flutuante do menu lateral quando recolhido */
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

  /* Destaque ativo nas listas de seções por âncora (ex.: Estatísticas) */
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

  const selectPorPagina = document.querySelector('[data-acao="mudar-por-pagina"]');
  if (selectPorPagina) {
    selectPorPagina.addEventListener('change', function() {
      const porPagina = encodeURIComponent(this.value);
      window.location.href = 'index.php?controller=tarefa&method=gestaoTarefa&pagina=1&por_pagina=' + porPagina;
    });
  }

  /* Página de Definições: troca de seções, modal de apagar conta e saudação personalizada */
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

  const toggleDinamica = document.getElementById('toggleSaudacaoDinamica');
  if (toggleDinamica) {
    toggleDinamica.addEventListener('change', function() {
      console.log(this.checked ? 'Saudação dinâmica ativada' : 'Saudação dinâmica desativada');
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
