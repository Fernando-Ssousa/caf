<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    die("<script>alert('Erro: Usuário não está logado.');</script>");
}
$userEmail = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favoritos</title>
    <link rel="stylesheet" href="../css/home.css">
    <link rel="stylesheet" href="../css/secoes.css">
</head>
<body>

<header>
    <div>
        <h1>Bem-vindo ao seu Painel de Opiniões!</h1>
    </div>
</header>

<div class="container">
    <nav class="menu-lateral">
        <h2>Menu</h2>
        <ul>
            <li><a href="perfil.html">Perfil</a></li>
            <li><a href="verFilmes.html">Ver Filmes</a></li>
            <li><a href="comentario.php">Comentários e Notas</a></li>
            <li><a href="favoritos.php">Favoritos</a></li>
            <li><a href="recomendados.html">Recomendados</a></li>
            <li><a href="melhorias.html">Sugestão</a></li>
            <div class="menu-saida"><li><a href="../php/logout.php" id="sair">Sair</a></li></div>
        </ul>
    </nav>
    
    <main class="conteudo-principal">
        <h2>Aqui está sua lista de filmes favoritos</h2>
        <div id="areaConteudo">
            <div id="favoritesContainer"></div>
        </div>
    </main>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const commentsAndRatingsContainer = document.getElementById("commentsAndRatingsContainer");
    const favoritesContainer = document.getElementById("favoritesContainer");

    if (!favoritesContainer) {
        console.error("'favoritesContainer' não encontrado.");
        return;
    }

    fetch("../php/get_movie_data.php")
        .then(response => response.json())
        .then(data => {
            console.log("Dados recebidos: ", data);

            if (data && data.comments && data.ratings && data.favorites) {
                const favorites = data.favorites;

                favoritesContainer.innerHTML = "";

                if (favorites.length > 0) {
                    favorites.forEach(movie => {
                        const movieId = movie.id || movie;

                        fetch(`../php/tmdb.php?action=details&id=${encodeURIComponent(movieId)}`)
                            .then(response => response.json())
                            .then(movieData => {
                                const posterPath = movieData.poster_path
                                    ? `https://image.tmdb.org/t/p/w200${movieData.poster_path}`
                                    : "https://via.placeholder.com/200x300?text=Sem+Imagem";
                                const movieTitle = movieData.title || "Título Desconhecido";

                                const favoriteElement = document.createElement("div");
                                favoriteElement.className = "favorite-item";
                                favoriteElement.style.border = "1px solid #ccc";
                                favoriteElement.style.margin = "10px";
                                favoriteElement.style.padding = "30px";
                                favoriteElement.style.textAlign = "center";
                                favoriteElement.style.maxWidth = "300px";
                                favoriteElement.style.marginBottom = "20px";
                                favoriteElement.innerHTML = `
                                    <img src="${posterPath}" alt="${movieTitle}" style="width: 100%; height: auto; max-width: 150px; margin-bottom: 10px;">
                                    <h3 style="font-size: 1.2em; margin: 10px 0;">${movieTitle}</h3>
                                    <button class="delete-favorite-btn" data-movie-id="${movieId}">Excluir</button>
                                `;

                                const deleteButton = favoriteElement.querySelector(".delete-favorite-btn");
                                deleteButton.addEventListener("click", () => {
                                    deleteFavorite(movieId, favoriteElement);
                                });

                                favoritesContainer.appendChild(favoriteElement);
                            })
                            .catch(err => {
                                console.error("Erro ao buscar detalhes do filme favorito:", err);
                                const favoriteElement = document.createElement("div");
                                favoriteElement.className = "favorite-item";
                                favoriteElement.innerHTML = `
                                    <h3>Erro ao carregar detalhes do filme com ID ${movieId}</h3>
                                `;
                                favoritesContainer.appendChild(favoriteElement);
                            });
                    });
                } else {
                    favoritesContainer.innerHTML = "<p>Nenhum filme favorito encontrado.</p>";
                }
            } else {
                favoritesContainer.innerHTML = "<p>Nenhum filme favorito encontrado.</p>";
            }
        })
        .catch(error => {
            console.error("Erro ao carregar dados:", error);
            favoritesContainer.innerHTML = "<p>Erro ao carregar dados.</p>";
        });
});

function deleteFavorite(movieId, favoriteElement) {
    fetch('../php/delete_favorite.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            movieId: movieId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            favoriteElement.remove();
            alert('Filme removido dos favoritos!');
        } else {
            alert('Erro ao remover filme dos favoritos: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro ao excluir favorito:', error);
        alert('Erro ao excluir favorito.');
    });
}


</script>

</body>
</html>