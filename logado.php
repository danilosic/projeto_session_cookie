<?php

    session_start();

    if(!isset($_SESSION["usuario"]))
    {
        echo "<p>Usuário não logado<p>";

        exit();
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logado</title>
</head>
<body>
    <h3>Bem-vindo!</h3>
    <h4>Usuário: <?php echo $_SESSION["usuario"]; ?> </h4>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>