<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = 'dados/usuarios.json';
    $users = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    foreach ($users as $user) {
        if ($user['email'] === $email && $user['senha'] === $senha) {
            session_start();
            $_SESSION['user_email'] = $user['email'];
            header('Location: html/recomendados.html');
            exit;
        }
    }
    $erro = "Credenciais incorretas. Tente novamente";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <div>
            <img src="css/img/CAF.jpeg"/>
        </div>
    </header>

    <div class="container">
        <h2>Login</h2>
        <form action="index.php" method="post">
            <div class="textbox">
                <input type="text" id="username" name="email" placeholder="Email" required>
            </div>
            <div class="textbox">
                <input type="password" id="password" name="senha" placeholder="Senha" required>
            </div>
            <button type="submit" class="btn">Entrar</button>
            <?php if (isset($erro)): ?>
                <h3 style="text-align: center;" class="erro"><?php echo $erro; ?></h3>
            <?php endif; ?>
        </form>

        <p>Ainda não tem uma conta? <a href="php/crud.php">Cadastre-se</a></p>
    </div>
    <script>
        const userEmail = "<?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>";
    </script>
</body>
</html>
