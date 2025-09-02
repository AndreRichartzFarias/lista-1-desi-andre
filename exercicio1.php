<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <label for="numero">Insira um numero</label>
        <input type="text" name="numero" id="numero">
        <!-- Added name="enviar" to the submit button so it can be checked in PHP -->
        <input type="submit" name="enviar" value="Enviar">
    </form>
<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['enviar'])) {
            $numero = $_POST['numero'];
            if (is_numeric($numero)) {
                if ($numero % 2 == 0) {
                    echo "O número $numero é par.";
                } else {
                    echo "O número $numero é ímpar.";
                }
            } else {
                echo "Por favor, insira um número válido.";
            }
        }
    }
?>
</body>
</html>