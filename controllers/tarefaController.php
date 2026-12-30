<?php
require_once __DIR__ . '/../models/tarefaModel.php';  // Importa o model da tarefa para acesso aos dados

class tarefaController {

    // Status que o usuário pode escolher (mesma grafia usada nas consultas da Home)
    private const STATUS = ['PENDENTE', 'CONCLUÍDA', 'CANCELADA'];

    // ===================== NOVA TAREFA =====================

    // Exibe o formulário de nova tarefa (modal)
    public function novaTarefa() {
        return $this->dadosFormNovaTarefa();
    }

    // Monta os dados do formulário de nova tarefa.
    // $valores: o que o usuário já digitou (usado quando o envio volta com erro)
    // $erro:    mensagem de erro do envio atual (existe só nesta resposta, não fica guardada na sessão)
    private function dadosFormNovaTarefa(array $valores = [], $erro = null) {
        date_default_timezone_set('America/Sao_Paulo');
        $dataPadrao = new DateTime();
        // Sugere 1 hora à frente: sobra tempo para preencher sem cair abaixo do mínimo de 5 minutos
        $dataPadrao->modify('+1 hour');

        return [
            'titulo'                => $valores['titulo'] ?? '',
            'tipotarefa'            => $valores['tipotarefa'] ?? '',
            'dataVencimento'        => $valores['datafim'] ?? $dataPadrao->format('Y-m-d\TH:i'),
            'prioridadePadrao'      => $valores['prioridade'] ?? 'média',
            'descricaoConteudo'     => $valores['descricao'] ?? '',
            'descricaoPlaceholder'  => 'Digite aqui (máx. 280 caracteres)',
            'erro'                  => $erro
        ];
    }

    private function validarData($data) {
        date_default_timezone_set('America/Sao_Paulo');
        $dataSelecionada = strtotime($data);
        $dataMinima = strtotime('+5 minutes');
        return ($dataSelecionada >= $dataMinima);
    }

    // Recebe o envio do formulário de nova tarefa (via fetch, de dentro do modal).
    // A view salvar.php mostra o resultado no próprio modal:
    // com erro, o formulário volta preenchido e com a mensagem; com sucesso, a confirmação.
    public function salvar() {
        $valores = [
            'titulo'     => trim($_POST['titulo'] ?? ''),
            'descricao'  => trim($_POST['descricao'] ?? ''),
            'tipotarefa' => trim($_POST['tipotarefa'] ?? ''),
            'prioridade' => $_POST['prioridade'] ?? '',
            'datafim'    => $_POST['datafim'] ?? ''
        ];

        $erro = null;
        if ($valores['titulo'] === '') {
            $erro = 'Título é obrigatório';
        } elseif ($valores['tipotarefa'] === '') {
            $erro = 'Tipo da tarefa é obrigatório';
        } elseif (!$this->validarData($valores['datafim'])) {
            $erro = 'Data de vencimento inválida. Deve ser no mínimo 5 minutos à frente.';
        }

        if ($erro === null) {
            $tarefaModel = new tarefaModel();
            $resultado = $tarefaModel->criarTarefa($valores + ['usu_id' => $_SESSION['usuario_id'] ?? null]);

            if ($resultado['sucesso']) {
                return ['sucesso' => 'Tarefa criada com sucesso!'];
            }
            $erro = $resultado['erro'] ?? 'Erro ao salvar a tarefa.';
        }

        return $this->dadosFormNovaTarefa($valores, $erro);
    }

    // ===================== MINHAS TAREFAS =====================

    public function gestaoTarefa() {
        $usu_id = $_SESSION['usuario_id'] ?? null;

        if (!$usu_id) {
            header("Location: index.php?controller=auth&method=login&expirado=1");
            exit;
        }

        $tarefaModel = new tarefaModel();
        $opcoesPorPagina = [5, 10, 20, 50];
        $porPagina = (int) ($_GET['por_pagina'] ?? 10);
        if (!in_array($porPagina, $opcoesPorPagina, true)) {
            $porPagina = 10;
        }

        // Aba escolhida: tabela (padrão) ou board (kanban)
        $visao = ($_GET['visao'] ?? '') === 'board' ? 'board' : 'tabela';

        // Filtros e ordenação vindos da URL (somente valores previstos)
        $escolher = function ($chave, array $validos, $padrao = '') {
            $valor = $_GET[$chave] ?? '';
            return in_array($valor, $validos, true) ? $valor : $padrao;
        };
        $filtros = [
            'busca'      => is_string($_GET['busca'] ?? '') ? trim($_GET['busca'] ?? '') : '',
            'status'     => $escolher('status', ['pendente', 'concluída', 'cancelada', 'atrasada']),
            'prioridade' => $escolher('prioridade', ['baixa', 'média', 'alta']),
            'tipo'       => is_string($_GET['tipo'] ?? '') ? ($_GET['tipo'] ?? '') : ''
        ];
        $ordem = $escolher('ordem', ['titulo', 'tipo', 'vencimento', 'prioridade', 'status', 'inicio', 'realizacao'], 'vencimento');
        $direcao = $escolher('dir', ['asc', 'desc'], 'asc');

        // No board o status é a própria coluna, então não filtra por ele
        if ($visao === 'board') {
            $filtros['status'] = '';
        }

        $totalTarefas = $tarefaModel->contarTarefasPorUsuario((int) $usu_id, $filtros);
        $totalPaginas = max(1, (int) ceil($totalTarefas / $porPagina));
        $paginaAtual = max(1, (int) ($_GET['pagina'] ?? 1));
        $paginaAtual = min($paginaAtual, $totalPaginas);
        $offset = ($paginaAtual - 1) * $porPagina;

        // O board mostra todas as tarefas de uma vez, por vencimento, sem paginação
        $tarefas = $visao === 'board'
            ? $tarefaModel->listarTarefasPaginadas((int) $usu_id, $totalTarefas, 0, $filtros)
            : $tarefaModel->listarTarefasPaginadas((int) $usu_id, $porPagina, $offset, $filtros, $ordem, $direcao);

        return [
            'visao' => $visao,
            'tarefas' => $tarefas,
            'paginaAtual' => $paginaAtual,
            'totalPaginas' => $totalPaginas,
            'totalTarefas' => $totalTarefas,
            'porPagina' => $porPagina,
            'opcoesPorPagina' => $opcoesPorPagina,
            'filtros' => $filtros,
            'ordem' => $ordem,
            'direcao' => $direcao,
            'tipos' => $tarefaModel->listarTiposPorUsuario((int) $usu_id)
        ];
    }

    // ===================== BOARD (KANBAN) =====================

    // Troca só o status, ao mover um card de coluna (via fetch). Responde em JSON.
    // ATRASADA não está em STATUS: é definida pelo sistema, não pelo usuário.
    public function atualizarStatus() {
        header('Content-Type: application/json; charset=utf-8');

        $taskId = $_POST['task_id'] ?? null;
        $status = $this->normalizarStatus($_POST['status'] ?? '');
        $ok = $_SERVER['REQUEST_METHOD'] === 'POST'
            && !empty($_POST['status'])
            && in_array($status, self::STATUS, true)
            && $this->buscarTarefaDoUsuario($taskId) !== null;
        $mensagem = $ok ? '' : 'Status ou tarefa inválidos.';

        if ($ok) {
            $tarefaModel = new tarefaModel();
            $resultado = $tarefaModel->atualizarStatus((int) $taskId, (int) $_SESSION['usuario_id'], $status);
            $ok = $resultado['sucesso'];
            $mensagem = $resultado['erro'] ?? '';
        }

        echo json_encode(['ok' => $ok, 'mensagem' => $mensagem], JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }

    // Busca a tarefa do usuário logado. Retorna o array com chaves minúsculas ou null.
    private function buscarTarefaDoUsuario($taskId) {
        if (!$taskId) {
            return null;
        }
        $tarefaModel = new tarefaModel();
        $tarefa = $tarefaModel->buscarTarefaPorIdEUsuario($taskId, $_SESSION['usuario_id']);
        return $tarefa ? array_change_key_case($tarefa, CASE_LOWER) : null;
    }

    // ===================== VER =====================

    // Exibe os detalhes da tarefa (modal)
    public function detalhesTarefa() {
        $tarefa = $this->buscarTarefaDoUsuario($_GET['task_id'] ?? null);

        if (!$tarefa) {
            return ['erro' => 'Tarefa não encontrada ou acesso não autorizado.'];
        }

        return [
            'id'             => $tarefa['task_id'] ?? '',
            'titulo'         => $tarefa['task_titulo'] ?? '',
            'descricao'      => $tarefa['task_descricao'] ?? '',
            'tipo'           => $tarefa['task_tipotarefa'] ?? '',
            'prioridade'     => $tarefa['task_prioridade'] ?? '',
            'dataVencimento' => $tarefa['task_datafim'] ?? ''
        ];
    }

    // ===================== EDITAR =====================

    // Exibe o formulário de edição (modal)
    public function editarTarefa() {
        $tarefa = $this->buscarTarefaDoUsuario($_GET['task_id'] ?? null);

        if (!$tarefa) {
            return ['erroCarregar' => 'Tarefa não encontrada ou acesso não autorizado.'];
        }

        return [
            'id'             => $tarefa['task_id'] ?? '',
            'titulo'         => $tarefa['task_titulo'] ?? '',
            'descricao'      => $tarefa['task_descricao'] ?? '',
            'tipo'           => $tarefa['task_tipotarefa'] ?? '',
            'prioridade'     => $tarefa['task_prioridade'] ?? '',
            'dataVencimento' => $tarefa['task_datafim'] ?? '',
            'status'         => $this->normalizarStatus($tarefa['task_status'] ?? ''),
            'statusOpcoes'   => $this->opcoesStatus($tarefa['task_status'] ?? ''),
            'erro'           => null
        ];
    }

    // Recebe o envio do formulário de edição (via fetch, de dentro do modal).
    // A view atualizar.php mostra o resultado no próprio modal, como em salvar().
    public function atualizar() {
        $usu_id = $_SESSION['usuario_id'] ?? null;
        if (!$usu_id) {
            header("Location: index.php?controller=auth&method=login&expirado=1");
            exit;
        }

        $taskId     = $_POST['task_id'] ?? null;
        $titulo     = trim($_POST['titulo'] ?? '');
        $tipotarefa = trim($_POST['tipotarefa'] ?? '');
        $prioridade = $_POST['prioridade'] ?? '';
        $datafim    = $_POST['datafim'] ?? '';
        $descricao  = trim($_POST['descricao'] ?? '');

        // Carrega a tarefa gravada: confirma o dono e permite saber o que mudou
        $atual = $this->buscarTarefaDoUsuario($taskId);
        if (!$atual) {
            return ['erroCarregar' => 'Tarefa não encontrada ou acesso não autorizado.'];
        }

        $status = $this->normalizarStatus($_POST['status'] ?? $atual['task_status'] ?? '');
        $statusOpcoes = $this->opcoesStatus($atual['task_status'] ?? '');

        $erro = null;
        if ($titulo === '' || $tipotarefa === '') {
            $erro = 'Título e tipo são obrigatórios.';
        } elseif (!in_array($status, $statusOpcoes, true)) {
            $erro = 'Status inválido.';
        } elseif ($this->dataMudou($datafim, $atual['task_datafim']) && !$this->validarData($datafim)) {
            // A regra dos 5 minutos só vale para uma data NOVA; tarefa vencida pode ser editada
            $erro = 'Data de vencimento inválida. A nova data deve ser no mínimo 5 minutos à frente.';
        } else {
            $tarefaModel = new tarefaModel();
            $resultado = $tarefaModel->atualizarTarefa([
                'task_id'     => $taskId,
                'usu_id'      => $usu_id,
                'titulo'      => $titulo,
                'tipotarefa'  => $tipotarefa,
                'prioridade'  => $prioridade,
                'datafim'     => $datafim,
                'descricao'   => $descricao,
                'status'      => $status
            ]);

            if ($resultado['sucesso']) {
                return ['sucesso' => 'Tarefa atualizada com sucesso!'];
            }
            $erro = $resultado['erro'] ?? 'Erro ao atualizar a tarefa.';
        }

        // Erro: o formulário volta com o que o usuário digitou e a mensagem (só nesta resposta)
        return [
            'id'             => $taskId,
            'titulo'         => $titulo,
            'descricao'      => $descricao,
            'tipo'           => $tipotarefa,
            'prioridade'     => $prioridade,
            'dataVencimento' => $datafim,
            'status'         => $status,
            'statusOpcoes'   => $statusOpcoes,
            'erro'           => $erro
        ];
    }

    // Compara as datas até o minuto (o campo datetime-local não envia segundos)
    private function dataMudou($nova, $gravada) {
        date_default_timezone_set('America/Sao_Paulo');
        return date('Y-m-d H:i', strtotime($nova)) !== date('Y-m-d H:i', strtotime($gravada));
    }

    // Maiúsculas, incluindo o Í (strtoupper não converte letras acentuadas)
    private function normalizarStatus($status) {
        $status = strtoupper(strtr(trim((string) $status), ['í' => 'Í']));
        return $status === '' ? 'PENDENTE' : $status;
    }

    // Opções do select. Um status já gravado fora da lista é mantido, para não ser trocado sem querer
    private function opcoesStatus($gravado) {
        return array_values(array_unique(array_merge(self::STATUS, [$this->normalizarStatus($gravado)])));
    }

    // ===================== APAGAR =====================

    // Exibe a confirmação de exclusão (modal)
    public function confirmarApagarTarefa() {
        $tarefa = $this->buscarTarefaDoUsuario($_GET['task_id'] ?? null);

        if (!$tarefa) {
            return ['erro' => 'Tarefa não encontrada ou acesso não autorizado.'];
        }

        return ['id' => $tarefa['task_id']];
    }

    // Apaga a tarefa (via fetch, de dentro do modal). Aceita somente POST.
    // A view apagarTarefa.php mostra o resultado no próprio modal.
    public function apagarTarefa() {
        $taskId = $_POST['task_id'] ?? null;
        $usu_id = $_SESSION['usuario_id'] ?? null;

        if (!$taskId || !$usu_id) {
            return ['erro' => 'Tarefa não identificada.'];
        }

        $tarefaModel = new tarefaModel();
        $resultado = $tarefaModel->apagarTarefa($taskId, $usu_id);

        if ($resultado['sucesso']) {
            return ['sucesso' => 'Tarefa apagada com sucesso!'];
        }
        return ['erro' => $resultado['erro'] ?? 'Erro ao apagar a tarefa.'];
    }

}
