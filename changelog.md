\# Changelog

## [0.4.0] - 2026-12-28
### Adicionado
\* Menus:
\* Versão inicial dos menus "Triturador de Papel" e "Meu Espaço".
\* Temas Visuais:
\* Suporte e alternância dinâmica a múltiplos temas visuais (incluindo Clear e Indigo).
\* Páginas e Telas:
\* Tela de Estatísticas com métricas simples e página de Termos de Uso.
\* Filtros e Pesquisa:
\* Barra de busca, filtros por status/prioridade, cabeçalhos de tabela clicáveis e paginação no gerenciamento de tarefas.
\* Navegação:
\* Botão "ver mais" nos cards da Dashboard (limitados a 5 itens) direcionando para a gestão filtrada.
\*Componentes:
\* Estrutura de partials (\`views/partials\`) e badges de status/prioridade reestilizadas.
### Alterado / Concluído
\* Conclusão das funcionalidades: Concluir tarefa, Cancelar tarefa e Apagar conta.
\* Data padrão automática ao criar nova tarefa.
### Corrigido
\* Correções e validações nas telas de alterar senha, edição de tarefa, cadastro e perfil.
\* Ajustes nos card views e exibição de status das tarefas pendentes e canceladas.


## [0.3.0] - 2026-12-16
### Adicionado
\* Paginação na tela de gerenciamento de tarefas.
\* Mensagens de sucesso e erro nos modais de tarefas.
### Alterado
\* Remoção completa de CSS e JS inline para \`style.css\` e \`script.js\`.
\* Exclusão de arquivos legados de backup e diretório \`views/docs\`.
\* Varredura e remoção de código morto e comentários em todo o projeto.


## [0.2.0] - 2026-12-05
### Alterado
\* Renomeação do projeto/repositório de \`LSX-2DoIt.\` para \`Keep\` (correção de falha em APIs e ferramentas de leitura causada pelo ponto final na URL).
\* Extração de CSS inline das views e scripts para \`styles.css\`, sem perda de funcionalidade.
\* Adequação das páginas antigas ao novo padrão visual dos cards.
\* Reestilização de objetos visuais da home, incluindo o botão sair.


## [0.1.1] - 2026-12-01
### Alterado
\* Continuidade da refatoração visual da interface:
- Redesign e padronização dos cards.
- Atualização do menu lateral de navegação.
- Reestilização dos botões de ação.
- Atualização da paleta de cores global.


## [0.1.0] - 2026-11-26
### Alterado
\* Adotado novo estilo visual nas views e refatorada a folha de estilos:
- views/auth/novaSenha.php
- views/auth/login.php
- views/estatisticas/estatisticas.php
- views/usuario/apagarConta.php
- public/css/style.css


