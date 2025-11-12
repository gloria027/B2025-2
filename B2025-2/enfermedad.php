<html>
<head>
    <title>Ejercicio 1 - Buscar enfermedad</title>
</head>
<body>
    <h2>Ejercicio 1: Buscar enfermedad</h2>
    <form method="get" action="enfermedad.php">
        <label for="enfermedad">Ingrese la enfermedad:</label>
        <input type="text" name="enfermedad" id="enfermedad" />
        <input type="submit" name="buscar" value="Buscar" />
    </form>
    <hr>

    <?php
    if (isset($_GET["buscar"])) {
        $enfermedades = [
            ["gripe", "evitar el frio directo", 2],
            ["dolor de barriga", "evitar lacteos y comida que produzca gases", 1],
            ["irritación de la piel", "evitar cremas y químicos con pH alto que afecte la piel", 3],
            ["fiebre", "descanso", 4]
        ];

        $buscar = ($_GET["enfermedad"]);
        $encontrada = false;

        foreach ($enfermedades as $dato) {
            if ($dato[0] == $buscar) {
                echo "<h3>Recomendación médica para '{$dato[0]}':</h3>";
                echo "{$dato[1]}<br>";
                echo "Días de descanso: {$dato[2]}<br>";
                $encontrada = true;
                break;
            }
        }
    }
    ?>
</body>
</html>
