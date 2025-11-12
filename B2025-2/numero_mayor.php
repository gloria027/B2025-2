<html>
<head>
    <title>Ejercicio 4 - Número mayor</title>
</head>
<body>
    <h2>Ejercicio 4: Mostrar el número mayor</h2>
    <form method="get" action="numero_mayor.php">
        <label for="nums">Ingrese números separados por coma:</label>
        <input type="text" name="nums" id="nums" placeholder="Ej: 1,2,4,56,3,6" />
        <input type="submit" name="buscar" value="Mostrar mayor" />
    </form>
    <hr>

    <?php
    if (isset($_GET["buscar"])) {
        $nums = isset($_GET["nums"]) ? $_GET["nums"] : "";
        $arr = array_map('trim', explode(",", $nums));

        $i = 0;
        $mayor = (int)$arr[0];

        do {
            if ((int)$arr[$i] > $mayor) {
                $mayor = (int)$arr[$i];
            }
            $i++;
        } while ($i < count($arr));

        echo "<h3>El número mayor es: $mayor</h3>";
    }
    ?>
</body>
</html>
