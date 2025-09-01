<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Ventas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h1>Calculadora de Ventas Restaurante</h1>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $desayunos = intval($_POST['desayunos']);
            $almuerzos = intval($_POST['almuerzos']);
            
            $precio_desayuno = 4500;
            $precio_almuerzo = 6800;
            $costo_desayuno = 1850;
            $costo_almuerzo = 3800;
            
            $venta_total = ($desayunos * $precio_desayuno) + ($almuerzos * $precio_almuerzo);
            $costo_total = ($desayunos * $costo_desayuno) + ($almuerzos * $costo_almuerzo);
            $ganancia = $venta_total - $costo_total;
            
            echo "<div class='results'>";
            echo "<h2>Resultados</h2>";
            echo "<p>Venta Total del Día: $" . number_format($venta_total, 2) . "</p>";
            echo "<p>Ganancia Obtenida: $" . number_format($ganancia, 2) . "</p>";
            if ($ganancia > 300000) {
                echo "<p class='reinvestir'>Reinvertir Ganancia</p>";
            } else {
                echo "<p class='no-invertir'>No debe invertir</p>";
            }
            echo "</div>";
        }
        ?>
        <form action="" method="post">
            <label for="desayunos">Número de Desayunos:</label>
            <input type="number" id="desayunos" name="desayunos" min="0" required>
            <label for="almuerzos">Número de Almuerzos:</label>
            <input type="number" id="almuerzos" name="almuerzos" min="0" required>
            <input type="submit" value="Calcular">
        </form>
    </div>
</body>

</html>
