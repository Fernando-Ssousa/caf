<?php
// Lê um arquivo .env simples (CHAVE=valor) e devolve um array associativo.
// Linhas vazias e comentários (#) são ignorados.
function carregarEnv($caminho)
{
    $variaveis = [];

    if (!is_readable($caminho)) {
        return $variaveis;
    }

    $linhas = file($caminho, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($linhas as $linha) {
        $linha = trim($linha);

        if ($linha === '' || $linha[0] === '#' || strpos($linha, '=') === false) {
            continue;
        }

        list($chave, $valor) = explode('=', $linha, 2);
        $chave = trim($chave);
        $valor = trim($valor);

        // Remove aspas simples ou duplas ao redor do valor
        if (strlen($valor) >= 2 && ($valor[0] === '"' || $valor[0] === "'") && substr($valor, -1) === $valor[0]) {
            $valor = substr($valor, 1, -1);
        }

        $variaveis[$chave] = $valor;
    }

    return $variaveis;
}
