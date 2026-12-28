<?php require_once __DIR__ . '/../partials/badges.php'; ?>
<link rel="icon" type="image/png" href="public/img/favicon-2-do-it.png" />

<?php if (!empty($dadosParaView['reporSaudacoes'])): ?><span class="oculto" data-repor-saudacoes></span><?php endif; ?>

<!-- Card headers de boas-vindas -->
    <div class="card-headers">
    <h1><?= htmlspecialchars($dadosParaView['saudacao'] ?? 'Bonjour') ?>, <?= htmlspecialchars($dadosParaView['nomeParaExibir']) ?>!</h1>
    </div>

<!-- Um futuro card interativo-->
    <div class="card-interativo">Naquela direção 👈 vive um Chapeleiro. E naquela outra direção 👉 vive uma Lebre de Março. Visite qualquer um dos dois: ambos são loucos. 😸😹🐈</div>

<!-- DIV PAI dos Cards estatísticos -->
    <div class="card-views-home-father">
    
    <!-- Card: Próximas Tarefas -->
    <div class="card-views-home">
    <span>Próximas Tarefas</span>
        <p><?= isset($dadosParaView['proximasTarefasQtd']) ? $dadosParaView['proximasTarefasQtd'] : '0' ?></p>
    </div>

    <!-- Card: Tarefas Concluídas ult 30 dias -->
    <div class="card-views-home">
        <span>Tarefas concluídas nos últimos 30 dias</span>
        <p><?= $dadosParaView['qtdConcluidasUlt30Dias'] ?? 0 ?></p>
    </div>

    <!-- Card: Total de tarefas cadastradas -->
    <div class="card-views-home">
        <span>Total de tarefas cadastradas</span>
        <p><?= $dadosParaView['totalTarefas'] ?? 0 ?></p>
    </div>

    <!-- Card: Tarefas com Alta Prioridade -->
    <div class="card-views-home">
        <span>Alta prioridade</span>
        <p><?= $dadosParaView['tarefasAltaPrioridade'] ?? 0 ?></p>
    </div>

    <!-- Card: Tarefas Canceladas -->
    <div class="card-views-home">
        <span>Tarefas canceladas</span>
        <p><?= $dadosParaView['tarefasCanceladas'] ?? 0 ?></p>
    </div>

    <!-- Card: Tarefas Atrasadas -->
    <div class="card-views-home">
        <span>Tarefas atrasadas</span>
        <p><?= $dadosParaView['tarefasAtrasadas'] ?? 0 ?></p>

    </div>
    </div>

<!-- cards tabela prox tarefas -->
    <div class="card">
    <div class="card-cabecalho">
        <div class="titulo-secao">Próximas tarefas</div>
        <a href="index.php?controller=tarefa&method=gestaoTarefa&amp;status=pendente&amp;ordem=vencimento&amp;dir=asc" class="link-ver-mais">ver mais</a>
    </div>
    <hr><br>
    <?php if (!empty($dadosParaView['proximasTarefasTabela'])): ?>
        <table class="tabela-tarefas">
        
            <thead>
                <tr>
                    <th>ID</th><th>Título</th><th>Tipo</th><th>Prioridade</th><th>Início</th><th>Fim</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dadosParaView['proximasTarefasTabela'] as $tarefa): ?>
                    <tr>
                        <td><?= htmlspecialchars($tarefa['TASK_ID']) ?></td>
                        <td><?= htmlspecialchars($tarefa['TASK_TITULO']) ?></td>
                        <td><?= htmlspecialchars($tarefa['TASK_TIPOTAREFA']) ?></td>
                        <td><?= badgePrioridade($tarefa['TASK_PRIORIDADE']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($tarefa['TASK_DATAINICIO'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($tarefa['TASK_DATAFIM'])) ?></td>
                        <td><?= badgeStatus($tarefa['TASK_STATUS']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?><p class="sem-tarefas-info">Sem tarefas próximas.</p><?php endif; ?>
    </div>    

<!-- cards tabela tarefas em atraso -->
    <div class="card">    
    <div class="card-cabecalho">
        <div class="titulo-secao">Tarefas em atraso</div>
        <a href="index.php?controller=tarefa&method=gestaoTarefa&amp;status=atrasada&amp;ordem=vencimento&amp;dir=asc" class="link-ver-mais">ver mais</a>
    </div>
    <hr><br>
    <?php if (!empty($dadosParaView['tarefasAtrasadasTabela'])): ?>
        <table class="tabela-tarefas">
            <thead>
                <tr>
                    <th>ID</th><th>Título</th><th>Tipo</th><th>Prioridade</th><th>Início</th><th>Vencimento</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dadosParaView['tarefasAtrasadasTabela'] as $t): ?>
                    <tr>
                        <td><?= $t['TASK_ID'] ?></td>
                        <td><?= htmlspecialchars($t['TASK_TITULO']) ?></td>
                        <td><?= htmlspecialchars($t['TASK_TIPOTAREFA']) ?></td>
                        <td><?= badgePrioridade($t['TASK_PRIORIDADE']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['TASK_DATAINICIO'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['TASK_DATAFIM'])) ?></td>
                        <td><?= badgeStatus($t['TASK_STATUS']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?><p class="sem-tarefas-info">Nenhuma tarefa em atraso.</p><?php endif; ?>
    </div>    

<!-- cards tabela Todas as tarefas -->
    <div class="card">
    <div class="card-cabecalho">
        <div class="titulo-secao">Todas as tarefas</div>
        <a href="index.php?controller=tarefa&method=gestaoTarefa&amp;ordem=inicio&amp;dir=desc" class="link-ver-mais">ver mais</a>
    </div>
    <hr><br>
    <?php if (!empty($dadosParaView['todasTarefasTabela'])): ?>
        <table class="tabela-tarefas">
            <thead>
                <tr>
                    <th>ID</th><th>Título</th><th>Tipo</th><th>Prioridade</th><th>Início</th><th>Vencimento</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dadosParaView['todasTarefasTabela'] as $t): ?>
                    <tr>
                        <td><?= $t['TASK_ID'] ?></td>
                        <td><?= htmlspecialchars($t['TASK_TITULO']) ?></td>
                        <td><?= htmlspecialchars($t['TASK_TIPOTAREFA']) ?></td>
                        <td><?= badgePrioridade($t['TASK_PRIORIDADE']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['TASK_DATAINICIO'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['TASK_DATAFIM'])) ?></td>
                        <td><?= badgeStatus($t['TASK_STATUS']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?><p class="sem-tarefas-info">Não há tarefas cadastradas.</p><?php endif; ?>
    </div>    

<!-- cards tabela tarefas realizadas -->
    <div class="card">
        <div class="card-cabecalho">
            <div class="titulo-secao">Últimas Tarefas realizadas</div>
            <a href="index.php?controller=tarefa&method=gestaoTarefa&amp;status=conclu%C3%ADda&amp;ordem=realizacao&amp;dir=desc" class="link-ver-mais">ver mais</a>
        </div>
        <hr><br>
        <?php if (!empty($dadosParaView['ultimasTarefasRealizadasTabela'])): ?>
            <table class="tabela-tarefas">
                <thead>
                    <tr>
                        <th>ID</th><th>Título</th><th>Tipo</th><th>Prioridade</th><th>Início</th><th>Vencimento</th><th>Data Realização</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dadosParaView['ultimasTarefasRealizadasTabela'] as $t): ?>
                    <tr>
                        <td><?= $t['TASK_ID'] ?></td>
                        <td><?= htmlspecialchars($t['TASK_TITULO']) ?></td>
                        <td><?= htmlspecialchars($t['TASK_TIPOTAREFA']) ?></td>
                        <td><?= badgePrioridade($t['TASK_PRIORIDADE']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['TASK_DATAINICIO'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['TASK_DATAFIM'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['TASK_DATAREALIZACAO'])) ?></td>
                        <td><?= badgeStatus($t['TASK_STATUS']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?><p class="sem-tarefas-info">Sem tarefas concluídas.</p><?php endif; ?>
    </div>    


