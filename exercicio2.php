<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <label for="numero">Insira um número</label>
        <input type="number" name="numero" id="">
        <input type="submit" value="Enviar" name="enviar">
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(isset($_POST['enviar'])) {
                $numero = $_POST['numero'];
                if(is_numeric($numero)) {
                for ($i = 0; $i <= 10; $i++) {
                    echo "$numero x $i = ". $numero * $i . "<br>";
                };
                
            } else {
                echo "Por favor, insira um número válido.";
            };

        };
    }
    ?>
</body>
</html>