/* Funções de modal */

function abrirModal() {
  // Exibe overlay
  const overlay = document.getElementById('overlay');
  overlay.style.display = 'flex';

  // Limpa conteúdo anterior (evita duplicação)
  const modal = document.getElementById('modalContent');
  // Corrigido: X apenas fecha o modal, sem redirecionar
  modal.innerHTML = '<span onclick="document.getElementById(\'overlay\').style.display=\'none\';" style="cursor:pointer; position:absolute; top:10px; right:15px; font-size:20px; font-weight:bold; color:#000;">X</span>';

  // Carrega conteúdo da página via fetch
  fetch('index.php?controller=novaTarefa&method=novaTarefa', {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
  .then(response => response.text())
  .then(html => {
    modal.innerHTML += html;
  })
  .catch(err => {
    modal.innerHTML += "<p style='color:red;'>Erro ao carregar conteúdo.</p>";
  });

  // Fecha ao clicar fora do card (overlay)
  overlay.onclick = function(e) {
    if (e.target === overlay) {
      overlay.style.display = 'none';
    }
  };
}

function abrirModalVer(taskId) {
  const overlay = document.getElementById('overlay');
  overlay.style.display = 'flex';
  const modal = document.getElementById('modalContent');
  modal.innerHTML = '<span onclick="document.getElementById(\'overlay\').style.display=\'none\';" style="cursor:pointer; position:absolute; top:10px; right:15px; font-size:20px; font-weight:bold; color:#000;">X</span>';

  fetch('index.php?controller=tarefa&method=detalhesTarefa&task_id=' + taskId, {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(response => response.text())
    .then(html => { modal.innerHTML += html; })
    .catch(err => { modal.innerHTML += "<p style='color:red;'>Erro ao carregar detalhes da tarefa.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) overlay.style.display = 'none'; };
}

function abrirModalEditar(taskId) {
  const overlay = document.getElementById('overlay');
  overlay.style.display = 'flex';
  const modal = document.getElementById('modalContent');
  modal.innerHTML = '<span onclick="document.getElementById(\'overlay\').style.display=\'none\';" style="cursor:pointer; position:absolute; top:10px; right:15px; font-size:20px; font-weight:bold; color:#000;">X</span>';

  fetch('index.php?controller=tarefa&method=editarTarefa&task_id=' + taskId, {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(response => response.text())
    .then(html => { modal.innerHTML += html; })
    .catch(err => { modal.innerHTML += "<p style='color:red;'>Erro ao carregar edição da tarefa.</p>"; });

  overlay.onclick = function(e) { if (e.target === overlay) overlay.style.display = 'none'; };
}

function abrirModalApagar(taskId) {
  const overlay = document.getElementById('overlay');
  overlay.style.display = 'flex';
  const modal = document.getElementById('modalContent');
  modal.innerHTML = `
    <h2>Tem certeza?</h2>
    <p>Esta ação não pode ser desfeita.</p>
    <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
      <button onclick="document.getElementById('overlay').style.display='none';"
              style="background-color:#c00; color:#fff; padding:10px 20px; border:none; cursor:pointer;">
        Cancelar
      </button>
      <button onclick="confirmarApagar(${taskId})"
              style="background-color:green; color:#fff; padding:10px 20px; border:none; cursor:pointer;">
        Confirmar
      </button>
    </div>
  `;
  overlay.onclick = function(e) { if (e.target === overlay) overlay.style.display = 'none'; };
}

function confirmarApagar(taskId) {
  fetch('index.php?controller=tarefa&method=apagarTarefa', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: 'task_id=' + encodeURIComponent(taskId)
  })
  .then(response => response.text())
  .then(html => {
    document.getElementById('overlay').style.display = 'none';
    location.reload();
  })
  .catch(err => {
    document.getElementById('modalContent').innerHTML =
      "<p style='color:red;'>Erro ao apagar tarefa.</p>";
  });
}


/* Modal de confirmação para apagar a conta (aberto pelo menu de Definições) */

// Palavra que o usuário precisa digitar para liberar o botão Apagar
const PALAVRA_CONFIRMA_APAGAR_CONTA = 'Desaparecer como o Gato';

function abrirModalApagarConta() {
  const overlay = document.getElementById('overlay');
  overlay.style.display = 'flex';
  const modal = document.getElementById('modalContent');
  modal.innerHTML = `
    <div class="modal-form">
      <h2>Pronto para virar fumaça?</h2>
      <p>"Assim como o Gato de Cheshire, seus dados vão sumir sem deixar vestígios (nem mesmo o sorriso)."</p>

      <label for="confirmaApagarConta">Digite <strong>${PALAVRA_CONFIRMA_APAGAR_CONTA}</strong> para confirmar:</label>
      <input type="text" id="confirmaApagarConta" autocomplete="off" oninput="verificarConfirmacaoApagarConta()">

      <div class="acoes-modal">
        <button type="button" class="btn-outline" onclick="document.getElementById('overlay').style.display='none';">Cancelar</button>
        <button type="button" class="btn-perigo" id="btnConfirmarApagarConta" onclick="confirmarApagarConta()" disabled>Apagar</button>
      </div>
    </div>
  `;
  overlay.onclick = function(e) { if (e.target === overlay) overlay.style.display = 'none'; };
  document.getElementById('confirmaApagarConta').focus();
}

// Habilita o botão Apagar somente quando a palavra digitada for exatamente a esperada
function verificarConfirmacaoApagarConta() {
  const digitado = document.getElementById('confirmaApagarConta').value.trim();
  document.getElementById('btnConfirmarApagarConta').disabled = (digitado !== PALAVRA_CONFIRMA_APAGAR_CONTA);
}

function confirmarApagarConta() {
  // Confere de novo antes de seguir (o botão desabilitado sozinho não é garantia)
  const digitado = document.getElementById('confirmaApagarConta').value.trim();
  if (digitado !== PALAVRA_CONFIRMA_APAGAR_CONTA) return;
  window.location.href = 'index.php?controller=usuario&method=apagarContaConfirmada';
}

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
        spans.forEach(span => { span.style.opacity = "0"; });
        menu.classList.remove("expandindo");
        requestAnimationFrame(() => {
          requestAnimationFrame(() => {
            spans.forEach(span => { span.style.opacity = ""; });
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
        spans.forEach(span => { span.style.opacity = "0"; });
        menu.classList.remove("expandindo");
        requestAnimationFrame(() => {
          requestAnimationFrame(() => {
            spans.forEach(span => { span.style.opacity = ""; });
          });
        });
      }
    });
  } else {
    menu.classList.remove("expandindo");
    menu.classList.add("retraido");
  }
}



/* Splash Screen */
document.addEventListener("DOMContentLoaded", function() {
  const splash = document.getElementById("splash");
  if (splash) {
    splash.classList.add("active");

    const messages = [
      "Colorindo post-its",
      "Desenhando emojis",
      "Etiquetando prioridades",
      "Alfinetando os alfinetes",
      "Organizando a bagunça"
    ];

    const msgEl = document.getElementById("loading-message");
    const boxes = document.querySelectorAll(".icon-box");
    const progressBar = document.querySelector(".progress-bar");
    const loading = document.getElementById("loading-screen");
    const welcome = document.getElementById("welcome-screen");

    const TEMPO_ENTRE_ICONES = 1000;
    const TEMPO_FADE = 1500;
    const TEMPO_BEM_VINDO = 2000;

    let step = 0;
    const totalSteps = boxes.length;

    const main = document.querySelector(".main-content");
    const footer = document.querySelector(".footer");
    const menu = document.querySelector(".menu-lateral-slide");
    const logoTopo = document.querySelector(".logo-topo-pagina");
    const btnSairTopo = document.querySelector(".btn-sair-topo");

    main.classList.add("fade-target");
    main.style.display = "none";
    footer.style.display = "none";
    menu.style.display = "none";
    if (logoTopo) logoTopo.style.display = "none";
    if (btnSairTopo) btnSairTopo.style.display = "none";

    function showStep() {
      if (step < totalSteps) {
        // mostra ícone
        boxes[step].style.opacity = 1;

        // mostra frase correspondente (inclusive a primeira)
        msgEl.textContent = messages[step];
        msgEl.style.opacity = 1;

        // atualiza barra
        progressBar.style.width = ((step + 1) / totalSteps) * 100 + "%";

        step++;
        setTimeout(showStep, TEMPO_ENTRE_ICONES);
      } else {
        // terminou carregamento → fade-out do loading
        setTimeout(() => {
          loading.style.opacity = 0;
          setTimeout(() => {
            loading.style.display = "none";

            // mostra bem-vindo com fade-in
            welcome.style.display = "flex";
            setTimeout(() => {
              welcome.style.opacity = 1;

              // depois fade-out do bem-vindo
              setTimeout(() => {
                welcome.style.opacity = 0;
                setTimeout(() => {
                  splash.style.display = "none";

                  // mostra layout com fade-in
                  main.style.display = "block";
                  footer.style.display = "block";
                  menu.style.display = "";
                  if (logoTopo) logoTopo.style.display = "";
                  if (btnSairTopo) btnSairTopo.style.display = "";

                  setTimeout(() => {
                    main.classList.add("visible");
                  }, 50);
                }, TEMPO_FADE);
              }, TEMPO_BEM_VINDO);
            }, 50);
          }, TEMPO_FADE);
        }, 500);
      }
    }

    showStep();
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
});
