<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    echo json_encode(['error' => 'Usuário não logado']);
    exit;
}

$userEmail = $_SESSION['user_email'];

$moviesFile = '../dados/filmes.json';

if (!file_exists($moviesFile)) {
    file_put_contents($moviesFile, json_encode([]));
}

$moviesData = json_decode(file_get_contents($moviesFile), true);

$requestData = json_decode(file_get_contents("php://input"), true);

$action = $requestData['action'] ?? null;

if ($action === null) {
    echo json_encode(['error' => 'Ação inválida']);
    exit;
}

switch ($action) {
    case 'addFavorite':
        $movie = $requestData['movie'];
        if (!isset($moviesData[$userEmail])) {
            $moviesData[$userEmail] = ['favorites' => [], 'comments' => [], 'ratings' => []];
        }

        $favorites = $moviesData[$userEmail]['favorites'];
        $exists = false;
        foreach ($favorites as $favorite) {
            if ($favorite['id'] === $movie['id']) {
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $moviesData[$userEmail]['favorites'][] = $movie;
            file_put_contents($moviesFile, json_encode($moviesData));
            echo json_encode(['success' => 'Filme adicionado aos favoritos']);
        } else {
            echo json_encode(['error' => 'O filme já está nos favoritos']);
        }
        break;

    case 'addComment':
        $movieId = $requestData['movieId'];
        $comment = $requestData['comment'];

        if (!isset($moviesData[$userEmail])) {
            $moviesData[$userEmail] = ['favorites' => [], 'comments' => [], 'ratings' => []];
        }

        $moviesData[$userEmail]['comments'][$movieId] = $comment;
        file_put_contents($moviesFile, json_encode($moviesData));
        echo json_encode(['success' => 'Comentário adicionado']);
        break;

    case 'rateMovie':
        $movieId = $requestData['movieId'];
        $rating = $requestData['rating'];

        if (!isset($moviesData[$userEmail])) {
            $moviesData[$userEmail] = ['favorites' => [], 'comments' => [], 'ratings' => []];
        }

        $moviesData[$userEmail]['ratings'][$movieId] = $rating;
        file_put_contents($moviesFile, json_encode($moviesData));
        echo json_encode(['success' => 'Avaliação adicionada']);
        break;

    default:
        echo json_encode(['error' => 'Ação inválida']);
        break;
}
?>
