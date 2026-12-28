<?php
require_once 'models/homeModel.php';
require_once 'models/definicoesModel.php';

require_once __DIR__ . '/../models/saudacaoModel.php';

class homeController {
    public function index() {
        
        $login = $_SESSION['usuario_logado'];
        $usuId = (int) ($_SESSION['usuario_id'] ?? 0);

        $model = new homeModel();
        $definicoesModel = new definicoesModel();

        // Busca valores numéricos (contagens)
        $saudacao = $definicoesModel->getSaudacaoParaHome($usuId);

        // Saudação dinâmica: uma frase por login, guardada na sessão (nunca chama a IA aqui)
        $reporSaudacoes = false;
        if ($definicoesModel->getSaudacaoDinamica($usuId)) {
            $saudacoes = new saudacaoModel();
            if (empty($_SESSION['saudacao_dinamica'])) {
                $_SESSION['saudacao_dinamica'] = $saudacoes->usarFrase();
            }
            $saudacao = $_SESSION['saudacao_dinamica'] ?? 'Bonjour';
            $reporSaudacoes = $saudacoes->precisaRepor();
        }
        $nomeParaExibir = $model->getNomeParaExibir($login);
        $proximasTarefasQtd = $model->getQtdProximasTarefas($login);
        $qtdConcluidasUlt30Dias = $model->getQtdConcluidasUlt30Dias($login);
        $totalTarefas = $model->getTotalTarefas($login);
        $tarefasAltaPrioridade = $model->getTarefasAltaPrioridade($login);
        $tarefasCanceladas = $model->getQtdTarefasCanceladas($login);
        $tarefasAtrasadas = $model->getTarefasAtrasadas($login);

        // Busca lista detalhada para cards de tabela
        $proximasTarefasTabela = $model->getProximasTarefasTabela($login);
        $tarefasAtrasadasTabela = $model->getTarefasAtrasadasTabela($login);
        $todasTarefasTabela = $model->getTodasTarefasTabela($login);
        $ultimasTarefasRealizadasTabela = $model->getUltimasTarefasRealizadasTabela($login);

        // Monta array para passar à view
        $dadosParaView = [
            'saudacao' => $saudacao,
            'reporSaudacoes' => $reporSaudacoes,
            'nomeParaExibir' => $nomeParaExibir,
            'proximasTarefasQtd' => $proximasTarefasQtd,
            'qtdConcluidasUlt30Dias' => $qtdConcluidasUlt30Dias,
            'totalTarefas' => $totalTarefas,
            'tarefasAltaPrioridade' => $tarefasAltaPrioridade,
            'tarefasCanceladas' => $tarefasCanceladas,
            'tarefasAtrasadas' => $tarefasAtrasadas,
            'proximasTarefasTabela' => $proximasTarefasTabela,
            'tarefasAtrasadasTabela' => $tarefasAtrasadasTabela,
            'todasTarefasTabela' => $todasTarefasTabela,
            'ultimasTarefasRealizadasTabela' => $ultimasTarefasRealizadasTabela 
        ];

        // Devolve os dados ao index.php, que captura a view e a injeta no layout
        return $dadosParaView;
    }
}
