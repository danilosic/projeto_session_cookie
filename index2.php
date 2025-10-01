<?php

    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        setcookie("cor_fundo", $_POST["cor"], time()+3600);
        header("Location: index2.php");
        exit();
    }

    $cor_fundo = isset($_COOKIE["cor_fundo"]) ? $_COOKIE["cor_fundo"] : "#FFFFFF" ;

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie</title>
</head>
<body style="background-color: <?php echo $cor_fundo ?> ">
    <h2>Exemplo Cookies</h2>
    <form method="POST" action="">
        <label for="cor"> Personalize o fundo: </label>
        <input type="color" name="cor" value=" <?php echo $cor_fundo ?> "><br><br>
        <button type="submit">Selecionar</button>
    </form>
    <p><a href="restaurar.php">Restaurar</a><p>
</body>
</html>