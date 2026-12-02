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

    public function apagarConta()
{
    require_once __DIR__ . '/../views/definicoes/apagarConta.php';
}

}
