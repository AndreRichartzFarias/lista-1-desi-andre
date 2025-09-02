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
    <input type="number" name="numero">
    <input type="submit" value="Enviar" name="enviar">

    </form>

    <?php

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $numero = $_POST['numero'];
        $end_number = 1;
        if(isset($_POST['enviar'])) {
            $i = 0;
            while ($i < $numero) {
                $end_number = $end_number * ($numero-$i);
                $i++;
            };
        };
        echo $end_number;
    };
    
    ?>
</body>
</html>