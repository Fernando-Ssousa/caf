<?php
// Proxy para a TMDB API.
// O JavaScript chama este arquivo, e ele consulta a TMDB usando a chave
// guardada no .env, assim a chave nunca fica exposta no navegador.
//
// Uso:
//   tmdb.php?action=popular
//   tmdb.php?action=search&query=nome+do+filme
//   tmdb.php?action=details&id=12345

session_start();
header('Content-Type: application/json; charset=utf-8');

function responder($status, $dados)
{
    http_response_code($status);
    echo json_encode($dados);
    exit;
}

// Só usuários logados podem usar o proxy (evita uso indevido da chave)
if (!isset($_SESSION['user_email'])) {
    responder(401, ['error' => 'Usuário não logado']);
}

require_once __DIR__ . '/env.php';
$env = carregarEnv(__DIR__ . '/../.env');
$apiKey = $env['TMDB_API_KEY'] ?? '';

if ($apiKey === '') {
    responder(500, ['error' => 'TMDB_API_KEY não configurada no arquivo .env']);
}

$language = 'pt-BR';
$base = 'https://api.themoviedb.org/3';
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'popular':
        $url = "$base/movie/popular?" . http_build_query([
            'api_key' => $apiKey,
            'language' => $language,
        ]);
        break;

    case 'search':
        $query = trim($_GET['query'] ?? '');
        if ($query === '') {
            responder(400, ['error' => 'Termo de pesquisa não informado']);
        }
        $url = "$base/search/movie?" . http_build_query([
            'api_key' => $apiKey,
            'language' => $language,
            'query' => $query,
        ]);
        break;

    case 'details':
        $id = $_GET['id'] ?? '';
        if (!ctype_digit((string) $id)) {
            responder(400, ['error' => 'ID de filme inválido']);
        }
        $url = "$base/movie/$id?" . http_build_query([
            'api_key' => $apiKey,
            'language' => $language,
        ]);
        break;

    default:
        responder(400, ['error' => 'Ação inválida']);
}

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
$resposta = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$erro = curl_error($ch);
curl_close($ch);

if ($resposta === false) {
    responder(502, ['error' => 'Falha ao consultar a TMDB: ' . $erro]);
}

// Repassa a resposta da TMDB para o navegador
http_response_code($status ?: 200);
echo $resposta;
