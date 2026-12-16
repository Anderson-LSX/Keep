<?php
require_once __DIR__ . '/../models/tarefaModel.php';  // Importa o model da tarefa para acesso aos dados
require_once __DIR__ . '/authController.php';        // Importa controller de autenticação (se necessário)

class tarefaController {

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
        $dataPadrao->modify('+5 minutes');

        return [
            'titulo'                => $valores['titulo'] ?? '',
            'tipotarefa'            => $valores['tipotarefa'] ?? '',
            'dataVencimento'        => $valores['datafim'] ?? $dataPadrao->format('Y-m-d\TH:i'),
            'dataMinima'            => $dataPadrao->format('Y-m-d\TH:i'),
            'prioridadePadrao'      => $valores['prioridade'] ?? 'média',
            'descricaoConteudo'     => $valores['descricao'] ?? '',
            'descricaoPlaceholder'  => 'Digite aqui (máx. 280 caracteres)',
            'anoAtual'              => date('Y'),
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

        $totalTarefas = $tarefaModel->contarTarefasPorUsuario((int) $usu_id);
        $totalPaginas = max(1, (int) ceil($totalTarefas / $porPagina));
        $paginaAtual = max(1, (int) ($_GET['pagina'] ?? 1));
        $paginaAtual = min($paginaAtual, $totalPaginas);
        $offset = ($paginaAtual - 1) * $porPagina;

        $tarefas = $tarefaModel->listarTarefasPaginadas((int) $usu_id, $porPagina, $offset);

        return [
            'tarefas' => $tarefas,
            'paginaAtual' => $paginaAtual,
            'totalPaginas' => $totalPaginas,
            'totalTarefas' => $totalTarefas,
            'porPagina' => $porPagina,
            'opcoesPorPagina' => $opcoesPorPagina
        ];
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
            'dataVencimento' => $tarefa['task_datafim'] ?? '',
            'dataMinima'     => date('Y-m-d\TH:i')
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
            'dataMinima'     => date('Y-m-d\TH:i'),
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

        $erro = null;
        if (!$taskId || $titulo === '' || $tipotarefa === '' || !$this->validarData($datafim)) {
            $erro = 'Preencha todos os campos corretamente.';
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
                'status'      => 'pendente'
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
            'dataMinima'     => date('Y-m-d\TH:i'),
            'erro'           => $erro
        ];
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
