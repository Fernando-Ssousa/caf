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

        $favoriteKey = null;
        foreach ($userData[$userEmail]['favorites'] as $key => $favorite) {
            if ($favorite['id'] == $movieId) {
                $favoriteKey = $key;
                break;
            }
        }

        if ($favoriteKey !== null) {
            unset($userData[$userEmail]['favorites'][$favoriteKey]);

            if (file_put_contents($jsonFilePath, json_encode($userData, JSON_PRETTY_PRINT))) {
                echo json_encode(['success' => true, 'message' => 'Favorito excluído com sucesso!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erro ao salvar o arquivo JSON']);
                error_log("Erro ao salvar o arquivo JSON");
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Favorito não encontrado para o movieId: ' . $movieId]);
            error_log("Favorito não encontrado para o movieId: $movieId");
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
