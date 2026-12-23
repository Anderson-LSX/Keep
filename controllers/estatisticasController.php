<?php
require_once __DIR__ . '/../models/estatisticasModel.php';

class estatisticasController {

    // Calcula os números da página de estatísticas
    public function estatisticas() {
        $model = new estatisticasModel();
        $t = $model->obterTotais((int) ($_SESSION['usuario_id'] ?? 0));

        $total = (int) ($t['total'] ?? 0);
        // Porcentagem sobre o total de tarefas cadastradas
        $porcento = function ($n) use ($total) {
            return $total > 0 ? $this->numero($n * 100 / $total) : '0';
        };

        $e = ['total' => $total, 'diasUso' => (int) ($t['dias_uso'] ?? 0)];

        foreach (['concluidas', 'vencidas', 'pendentes', 'baixa', 'media', 'alta'] as $chave) {
            $e[$chave] = (int) ($t[$chave] ?? 0);
            $e[$chave . 'Pct'] = $porcento($e[$chave]);
        }

        $e['altaPendentes']  = (int) ($t['alta_pendentes'] ?? 0);
        $e['criadasMes']     = (int) ($t['criadas_mes'] ?? 0);
        $e['concluidasMes']  = (int) ($t['concluidas_mes'] ?? 0);
        $e['mediaDias']      = isset($t['media_dias']) ? $this->numero($t['media_dias']) : '0';
        $e['semRealizacao']  = (int) ($t['sem_realizacao_vencidas'] ?? 0);
        $e['mediaSemanal']   = $this->numero((int) ($t['criadas_30dias'] ?? 0) / (30 / 7));

        return ['estatisticas' => $e];
    }

    // Uma casa decimal, com vírgula, sem ",0" sobrando
    private function numero($valor) {
        return str_replace(',0', '', number_format((float) $valor, 1, ',', '.'));
    }
}
