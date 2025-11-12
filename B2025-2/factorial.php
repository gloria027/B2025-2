<html>
<head>
    <title>Ejercicio 3 - Factorial con do y while</title>
</head>
<body>
    <h2>Ejercicio 3: Calcular factorial</h2>
    <form method="get" action="factorial.php">
        <label for="n">Ingrese un número:</label>
        <input type="number" name="n" id="n" />
        <input type="submit" name="calcular" value="Calcular factorial" />
    </form>
    <hr>

    <?php
    if (isset($_GET["calcular"])) {
        $n = isset($_GET["n"]) ? (int)$_GET["n"] : 0;
        $resultado = 1;
        $i = $n;

        if ($n == 0) {
            $resultado = 1;
        } else {
            do {
                $resultado *= $i;
                $i--;
            } while ($i > 0);
        }

        echo "<h3>El factorial de $n es: $resultado</h3>";
    }
    ?>
</body>
</html>
