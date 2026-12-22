<?php
// Partial de apresentação: gera as badges de Status e de Prioridade usadas nas tabelas.
// Só decide qual classe de cor usar a partir do valor recebido; as cores ficam no CSS de cada tema.
// Uso nas views: require_once __DIR__ . '/../partials/badges.php';
// Não depende da extensão mbstring (que pode estar desativada no PHP).

if (!function_exists('badgeMinusculo')) {
    // Minúsculas com acentos (strtolower sozinho não converte 'Í', 'Ã', etc.)
    function badgeMinusculo($valor)
    {
        $valor = strtr(trim((string) $valor), [
            'Á' => 'á', 'À' => 'à', 'Â' => 'â', 'Ã' => 'ã',
            'É' => 'é', 'Ê' => 'ê', 'Í' => 'í',
            'Ó' => 'ó', 'Ô' => 'ô', 'Õ' => 'õ', 'Ú' => 'ú', 'Ç' => 'ç'
        ]);
        return strtolower($valor);
    }
}

if (!function_exists('badgeNormalizar')) {
    // Minúsculas e sem acento, para 'CONCLUÍDA', 'concluída' e 'concluida' darem o mesmo resultado
    function badgeNormalizar($valor)
    {
        return strtr(badgeMinusculo($valor), [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a',
            'é' => 'e', 'ê' => 'e', 'í' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ç' => 'c'
        ]);
    }
}

if (!function_exists('badgeRotulo')) {
    // Primeira letra maiúscula, como o texto era exibido na tela de gestão
    function badgeRotulo($valor)
    {
        return ucfirst(badgeMinusculo($valor));
    }
}

if (!function_exists('badgeStatus')) {
    // Badge retangular colorida da coluna Status
    function badgeStatus($status)
    {
        if (trim((string) $status) === '') {
            return ''; // sem valor, sem badge
        }
        $cores = [
            'pendente'     => 'amarelo',
            'concluida'    => 'verde',
            'atrasada'     => 'vermelho',
            'andamento'    => 'azul',
            'em andamento' => 'azul',
            'cancelada'    => 'cinza'
        ];
        $cor = $cores[badgeNormalizar($status)] ?? 'cinza';
        return '<span class="badge badge-' . $cor . '">' . htmlspecialchars(badgeRotulo($status)) . '</span>';
    }
}

if (!function_exists('badgePrioridade')) {
    // Badge com bolinha colorida da coluna Prioridade
    function badgePrioridade($prioridade)
    {
        if (trim((string) $prioridade) === '') {
            return ''; // sem valor, sem badge
        }
        $cores = [
            'alta'  => 'vermelho',
            'media' => 'amarelo',
            'baixa' => 'verde'
        ];
        $cor = $cores[badgeNormalizar($prioridade)] ?? 'cinza';
        return '<span class="badge badge-prio badge-prio-' . $cor . '">' . htmlspecialchars(badgeRotulo($prioridade)) . '</span>';
    }
}
