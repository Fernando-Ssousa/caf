<?php
$dados_usuarios = "../dados/usuarios.json";

function criarOuAtualizarArquivo($dados_usuarios, $novo_usuario) {
    if (file_exists($dados_usuarios)) {
        $usuarios = json_decode(file_get_contents($dados_usuarios), true);
    } else {
        $usuarios = [];
    }

    $usuarios[$novo_usuario['email']] = [
        'email' => $novo_usuario['email'],
        'senha' => $novo_usuario['senha']
    ];

    file_put_contents($dados_usuarios, json_encode($usuarios, JSON_PRETTY_PRINT));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $novo_usuario = [
        'email' => $email,
        'senha' => $senha
    ];

    criarOuAtualizarArquivo($dados_usuarios, $novo_usuario);

    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>

  <header>
    <div>
      <img src="../css/img/CAF.jpeg"/>
    </div>
  </header>

  <div class="container">
    <h2>Cadastre-se</h2>
    <form action="crud.php" method="post" style="height: 350px; margin-bottom: 50px;">
      <div class="form-group row">
        <div class="col-8">
          <input name="login" placeholder="Usuário" type="text" class="form-control" required="required">
        </div>
      </div>
      <div class="form-group row">
        <div class="col-8">
          <input name="email" placeholder="E-mail" type="email" class="form-control" required="required">
        </div>
      </div>

      <div class="form-group row">
        <div class="col-8">
          <input name="senha" placeholder="Senha" type="password" class="form-control" required="required">
        </div>
      </div>
      <div class="form-group row">
        <div class="offset-4 col-3">
          <button name="submit" type="submit" class="btn btn-primary">Cadastrar</button>
        </div>
      </div>
    </form>
  </div>
</body>

</html>
