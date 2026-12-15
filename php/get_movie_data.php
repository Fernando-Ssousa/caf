<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['user_email'])) {
    echo json_encode(['error' => 'Usuário não logado']);
    exit;
}

$userEmail = $_SESSION['user_email'];
$moviesFile = '../dados/filmes.json';

if (!file_exists($moviesFile)) {
    echo json_encode(['error' => 'Arquivo de filmes não encontrado']);
    exit;
}

$moviesData = json_decode(file_get_contents($moviesFile), true);

if (isset($moviesData[$userEmail])) {
    echo json_encode($moviesData[$userEmail]);
} else {
    echo json_encode(['error' => 'Nenhum dado encontrado para o usuário']);
}
?>