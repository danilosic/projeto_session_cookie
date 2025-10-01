<?php

    session_start();

    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $_SESSION["usuario"] = $_POST["usuario"];
        header("Location: logado.php");
        exit();
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo Sessão</title>
</head>
<body>
    <h2>Trabalhando com Sessões no PHP</h2>
    <form method="POST" action="">
        <label for="usuario">Usuário: </label>
        <input type="text" name="usuario"><br><br>
        <label for="senha">Senha: </label>
        <input type="password" name="senha"><br><br>
        <button type="submit">Logar</button>
    </form>
</body>
</html>

