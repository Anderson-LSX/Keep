<?php

class definicoesController
{
    public function definicoes()
    {
        // Aqui você pode futuramente carregar dados, se necessário.
        $dadosParaView = []; // Inicialmente vazio

        // Devolve os dados ao index.php, que captura a view e a injeta no layout
        return $dadosParaView;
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
