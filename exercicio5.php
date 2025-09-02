
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <label for="numero1">Insira o primeiro número</label>
        <input type="number" name="numero1">
        <br>
        <label for="numero2">Insira o segundo número</label>
        <input type="number" name="numero2">
        <br>
        <input type="submit" value="Enviar" name="enviar">
    </form>
    <?php
    function somaDivisores($n) {
        $soma = 0;
        for ($i = 1; $i < $n; $i++) {
            if ($n % $i == 0) {
                $soma += $i;
            }
        }
        return $soma;
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $numero1 = $_POST['numero1'];
        $numero2 = $_POST['numero2'];
        if (isset($_POST['enviar'])) {
            if (is_numeric($numero1) && is_numeric($numero2)) {
                if ($numero1 > 0 && $numero2 > 0) {
                    $soma1 = somaDivisores($numero1);
                    $soma2 = somaDivisores($numero2);
                    if ($soma1 == $numero2 && $soma2 == $numero1) {
                        echo "Os números $numero1 e $numero2 são números amigos!";
                    } else {
                        echo "Os números $numero1 e $numero2 não são números amigos!";
                    }
                } else {
                    echo "Por favor, insira números positivos!";
                }
            } else {
                echo "Por favor, insira números válidos.";
            }
        }
    }
    ?>
</body>
</html>