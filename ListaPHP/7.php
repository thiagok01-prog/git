<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="GET">
        <label for="numero">Número:</label>
        <input type="number" name="numero" id="numero" required>
        <input type="submit" value="Gerar Tabuada">
    </form>

    <?php
    if (isset($_GET['numero']) && $_GET['numero'] !== '') {
        $numero = (int) $_GET['numero'];

        function tabuada($n) {
            echo "<h3>Tabuada do $n:</h3>";
            echo "<ul>";
            for ($i = 1; $i <= 10; $i++) {
                $resultado = $i * $n;
                echo "<li>$n x $i = $resultado</li>";
            }
            echo "</ul>";
        }

        tabuada($numero);
    }
    ?>
</body>
</html>