<html>
<head>
    <title>Ejercicio 2 - Contar letras 'a'</title>
</head>
<body>
    <h2>Ejercicio 2: Contar letras 'a'</h2>
    <form method="get" action="palabra.php">
        <label for="palabra">Ingrese una palabra:</label>
        <input type="text" name="palabra" id="palabra" />
        <input type="submit" name="contar" value="Contar 'a'" />
    </form>
    <hr>

    <?php
    if (isset($_GET["contar"])) {
        $palabra = isset($_GET["palabra"]) ? $_GET["palabra"] : "";
        $contador = 0;

        for ($i = 0; $i < strlen($palabra); $i++) {
            if ($palabra[$i] == 'a') {
                $contador++;
            }
        }

        echo "<h3>La palabra '$palabra' contiene $contador letras 'a'.</h3>";
    }
    ?>
</body>
</html>
