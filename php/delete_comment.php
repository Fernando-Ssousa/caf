<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    echo json_encode(['success' => false, 'message' => 'Usuário não está logado']);
    exit;
}

$userEmail = $_SESSION['user_email'];
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['movieId'])) {
    $movieId = $data['movieId'];
    error_log("Recebido movieId: $movieId para o usuário: $userEmail");

    $jsonFilePath = '../dados/filmes.json';

    if (file_exists($jsonFilePath)) {
        $jsonData = file_get_contents($jsonFilePath);
        $userData = json_decode($jsonData, true);

        if ($userData === null) {
            echo json_encode(['success' => false, 'message' => 'Erro ao decodificar JSON']);
            error_log("Erro ao decodificar JSON: " . json_last_error_msg());
            exit;
        }

        if (isset($userData[$userEmail]['comments'][$movieId]) || isset($userData[$userEmail]['ratings'][$movieId])) {
            error_log("Comentário ou avaliação encontrado para o movieId: $movieId, excluindo...");

            unset($userData[$userEmail]['comments'][$movieId]);
            unset($userData[$userEmail]['ratings'][$movieId]);

            if (file_put_contents($jsonFilePath, json_encode($userData, JSON_PRETTY_PRINT))) {
                echo json_encode(['success' => true, 'message' => 'Comentário e avaliação excluídos com sucesso!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erro ao salvar o arquivo JSON']);
                error_log("Erro ao salvar o arquivo JSON");
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Comentário ou avaliação não encontrado para o movieId: ' . $movieId]);
            error_log("Comentário ou avaliação não encontrado para o movieId: $movieId");
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Arquivo JSON não encontrado']);
        error_log("Arquivo JSON não encontrado em: $jsonFilePath");
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID do filme não fornecido']);
    error_log("ID do filme não fornecido");
}
?>