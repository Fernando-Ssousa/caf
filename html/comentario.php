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
    <title>Comentários e Notas</title>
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
        <h2>Veja comentários e suas notas sobre os filmes</h2>
        <div id="areaConteudo">
            <div id="commentsAndRatingsContainer"></div>
        </div>
    </main>
</div>

<script>

document.addEventListener("DOMContentLoaded", () => {
    const commentsAndRatingsContainer = document.getElementById("commentsAndRatingsContainer");

    if (!commentsAndRatingsContainer) {
        console.error("Elemento 'commentsAndRatingsContainer' não encontrado.");
        return;
    }

    fetch("../php/get_movie_data.php")
        .then(response => response.json())
        .then(data => {
            console.log("Dados recebidos: ", data);

            if (data && data.comments && data.ratings) {
                const comments = data.comments;
                const ratings = data.ratings;

                commentsAndRatingsContainer.innerHTML = "";

                const movieIds = Object.keys(comments);
                const movieIdr = Object.keys(ratings);

                const allMovieIds = new Set([...movieIds, ...movieIdr]);

                if (allMovieIds.size > 0) {
                    allMovieIds.forEach(movieId => {
                        const comment = comments[movieId] || "Sem comentário";
                        const rating = ratings[movieId] || "Sem avaliação";

                        fetch(`../php/tmdb.php?action=details&id=${encodeURIComponent(movieId)}`)
                            .then(response => response.json())
                            .then(movieData => {
                                const posterPath = movieData.poster_path
                                    ? `https://image.tmdb.org/t/p/w200${movieData.poster_path}`
                                    : "https://via.placeholder.com/200x300?text=Sem+Imagem";
                                const movieTitle = movieData.title || "Título Desconhecido";

                                const commentElement = document.createElement("div");
                                commentElement.className = "comment-item";
                                commentElement.style.border = "1px solid #ccc";
                                commentElement.style.margin = "10px";
                                commentElement.style.padding = "30px";
                                commentElement.style.textAlign = "center";
                                commentElement.style.maxWidth = "300px";
                                commentElement.style.marginBottom = "20px";
                                commentElement.innerHTML = `
                                    <img src="${posterPath}" alt="${movieTitle}" style="width: 100%; height: auto; max-width: 150px; margin-bottom: 10px;">
                                    <h3 style="font-size: 1.2em; margin: 10px 0;">${movieTitle}</h3>
                                    <p><strong>Comentário:</strong> ${comment}</p>
                                    <p><strong>Nota:</strong> ${rating}</p>
                                    <button class="delete-btn" data-movie-id="${movieId}">Excluir</button>
                                `;

                                const deleteBtn = commentElement.querySelector(".delete-btn");
                                deleteBtn.addEventListener("click", () => {
                                    deleteComment(movieId);
                                });

                                commentsAndRatingsContainer.appendChild(commentElement);
                            })
                            .catch(err => {
                                console.error("Erro ao buscar detalhes do filme:", err);
                                const commentElement = document.createElement("div");
                                commentElement.className = "comment-item";
                                commentElement.innerHTML = `
                                    <h3>Erro ao carregar detalhes do filme com ID ${movieId}</h3>
                                    <p><strong>Comentário:</strong> ${comment}</p>
                                    <p><strong>Nota:</strong> ${rating}</p>
                                    <button class="delete-btn" data-movie-id="${movieId}">Excluir</button>
                                `;
                                commentsAndRatingsContainer.appendChild(commentElement);
                            });
                    });
                } else {
                    commentsAndRatingsContainer.innerHTML = "<p>Nenhum comentário ou avaliação encontrado.</p>";
                }
            } else {
                commentsAndRatingsContainer.innerHTML = "<p>Nenhum comentário ou avaliação encontrado.</p>";
            }
        })
        .catch(error => {
            console.error("Erro ao carregar dados:", error);
            commentsAndRatingsContainer.innerHTML = "<p>Erro ao carregar dados.</p>";
        });

    function deleteComment(movieId) {
    console.log("Tentando excluir comentário ou avaliação para o movieId:", movieId);

    fetch("../php/delete_comment.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify({ movieId: movieId }),
    })
    .then((response) => response.json())
    .then((data) => {
        console.log("Resposta da exclusão:", data);
        if (data.success) {
            alert("Comentário ou avaliação excluído com sucesso!");
            const commentElement = document.querySelector(`button[data-movie-id="${movieId}"]`).parentElement;
            commentElement.remove();
        } else {
            alert("Erro ao excluir o comentário: " + data.message);
        }
    })
    .catch((error) => {
        console.error("Erro ao excluir comentário:", error);
        alert("Erro ao excluir o comentário.");
    });
    }

    
});

</script>

</body>
</html>