<?php
require_once __DIR__ . '/../models/definicoesModel.php';

class definicoesController
{
    public function definicoes()
    {
        $usuId = (int) ($_SESSION['usuario_id'] ?? 0);
        $model = new definicoesModel();
        $saudacao = $model->getSaudacaoConfig($usuId);

        // Devolve os dados ao index.php, que captura a view e a injeta no layout
        return [
            'saudacaoAtiva' => $saudacao['ativa'],
            'saudacaoTexto' => $saudacao['texto']
        ];
    }

    // Salva a configuração de saudação personalizada via fetch (JSON)
    public function salvarSaudacao()
    {
        header('Content-Type: application/json; charset=utf-8');
        $usuId = (int) ($_SESSION['usuario_id'] ?? 0);
        if (!$usuId) {
            http_response_code(401);
            echo json_encode(['ok' => false]);
            exit;
        }

        $ativa = !empty($_POST['ativa']) && $_POST['ativa'] === '1';
        $texto = $_POST['texto'] ?? 'Bonjour';

        $model = new definicoesModel();
        $ok = $model->salvarSaudacaoConfig($usuId, $ativa, $texto);

        echo json_encode(['ok' => $ok]);
        exit;
    }

    // Modal de confirmação para apagar a conta.
    // Segue o mesmo fluxo das outras telas: devolve os dados ao index.php,
    // que carrega views/definicoes/apagarConta.php (sem layout, pois a chamada vem via fetch).
    public function apagarConta()
    {
        return [
            'palavraConfirmacao' => 'Desaparecer como o Gato'
        ];
    }

}
