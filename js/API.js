// RECOMENDADOS

document.addEventListener('DOMContentLoaded', () => {
    loadFavorites();
});
async function fetchRecommendedMovies() {
    try {
        const response = await fetch('../php/tmdb.php?action=popular');
        const data = await response.json();

        if (!data.results) {
            throw new Error(data.error || 'Resposta inesperada do servidor');
        }

        displayMovies(data.results);
    } catch (error) {
        console.error('Erro ao buscar filmes:', error);
    }
}

function displayMovies(movies) {
    const recomendadosContainer = document.getElementById('recomendados');
    recomendadosContainer.innerHTML = '';

    movies.forEach(movie => {
        const movieCard = document.createElement('div');
        movieCard.classList.add('movie-card');
        
        const movieTitle = document.createElement('h3');
        movieTitle.textContent = movie.title;

        const moviePoster = document.createElement('img');
        moviePoster.src = `https://image.tmdb.org/t/p/w200${movie.poster_path}`;
        moviePoster.alt = movie.title;

        const movieOverview = document.createElement('p');
        movieOverview.textContent = movie.overview;

        movieCard.appendChild(moviePoster);
        movieCard.appendChild(movieTitle);
        movieCard.appendChild(movieOverview);
        
        recomendadosContainer.appendChild(movieCard);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    fetchRecommendedMovies();
});

// RECOMENDADOS

// VER FILMES

const userEmail = "<?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>";

async function searchMovies() {
    const query = document.getElementById('searchInput').value;

    if (query.trim() === '') {
        alert('Por favor, digite um termo de pesquisa.');
        return;
    }

    try {
        const response = await fetch(`../php/tmdb.php?action=search&query=${encodeURIComponent(query)}`);
        const data = await response.json();

        if (!data.results) {
            throw new Error(data.error || 'Resposta inesperada do servidor');
        }

        displayResults(data.results);
    } catch (error) {
        console.error('Erro ao buscar filmes:', error);
    }
}

function displayResults(results) {
    const resultsContainer = document.getElementById('results');
    resultsContainer.innerHTML = '';

    if (results.length === 0) {
        resultsContainer.innerHTML = '<p>Nenhum filme encontrado.</p>';
        return;
    }

    results.forEach(movie => {
        const resultItem = document.createElement('div');
        resultItem.classList.add('result-item');

        const posterPath = movie.poster_path ? `https://image.tmdb.org/t/p/w200${movie.poster_path}` : '';
        const poster = document.createElement('img');
        poster.classList.add('poster');
        poster.src = posterPath;
        poster.alt = movie.title;

        const details = document.createElement('div');
        details.classList.add('details');

        const info = document.createElement('div');
        info.classList.add('info');

        const title = document.createElement('p');
        title.classList.add('title');
        title.textContent = movie.title;

        const releaseDate = document.createElement('p');
        releaseDate.classList.add('release-date');
        releaseDate.textContent = `Data de lançamento: ${movie.release_date || 'N/A'}`;

        const overview = document.createElement('p');
        overview.classList.add('overview');
        overview.textContent = movie.overview;

        info.appendChild(title);
        info.appendChild(releaseDate);
        info.appendChild(overview);
        details.appendChild(poster);
        details.appendChild(info);

        const buttons = document.createElement('div');
        buttons.classList.add('buttons');

        const commentButton = document.createElement('button');
        commentButton.textContent = 'Comentar';
        commentButton.onclick = () => addComment(movie.id);

        const rateButton = document.createElement('button');
        rateButton.textContent = 'Avaliar';
        rateButton.onclick = () => rateMovie(movie.id);

        const favoriteButton = document.createElement('button');
        favoriteButton.textContent = 'Favoritar';
        favoriteButton.onclick = () => addFavorite(movie);

        buttons.appendChild(commentButton);
        buttons.appendChild(rateButton);
        buttons.appendChild(favoriteButton);
        details.appendChild(buttons);

        resultItem.appendChild(details);
        resultsContainer.appendChild(resultItem);
    });
}

function addFavorite(movie) {
    if (!userEmail) {
        console.error('Usuário não logado.');
        return;
    }

    const favoriteData = { id: movie.id, title: movie.title };

    fetch('../php/save_movie_data.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'addFavorite',
            email: userEmail,
            movie: favoriteData
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            console.error('Erro:', data.error);
        } else {
            console.log('Filme adicionado aos favoritos:', data);
        }
    })
    .catch(error => console.error('Erro ao adicionar aos favoritos:', error));
}

function addComment(movieId) {
    const comment = prompt('Digite seu comentário:');
    if (!userEmail) {
        console.error('Usuário não logado.');
        return;
    }

    if (comment) {
        fetch('../php/save_movie_data.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ action: 'addComment', email: userEmail, movieId, comment }),
        })
        .then(response => response.json())
        .then(data => {
            console.log('Comentário adicionado:', data);
        })
        .catch(error => console.error('Erro ao adicionar comentário:', error));
    }
}

function rateMovie(movieId) {
    const rating = prompt('Dê uma nota para o filme (1 a 10):');
    if (!userEmail) {
        console.error('Usuário não logado.');
        return;
    }

    if (rating && rating >= 1 && rating <= 10) {
        fetch('../php/save_movie_data.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ action: 'rateMovie', email: userEmail, movieId, rating }),
        })
        .then(response => response.json())
        .then(data => {
            console.log('Avaliação adicionada:', data);
        })
        .catch(error => console.error('Erro ao adicionar avaliação:', error));
    } else {
        alert('A avaliação deve ser um número entre 1 e 10.');
    }
}

// VER FILMES