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
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $numero = $_POST['numero'];
        if (isset($_POST['enviar'])) {
            if (is_numeric($numero)) {
                if ($numero < 0) {
                    echo "O número é negativo!";
                } else if ($numero > 0) {
                    echo "O número é positivo!";
                } else {
                    echo "O número é nulo!";
                }
            } else {
                echo "Por favor, insira um número válido.";
            }
        }
    }
    ?>
</body>
</html>