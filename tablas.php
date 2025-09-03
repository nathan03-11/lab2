<?php
class Tablas {
    public function generarTabla($numero) {
        $resultado = "<h2>Tabla del $numero</h2><table><tr><th>Operación</th><th>Resultado</th></tr>";
        for ($i = 1; $i <= 10; $i++) {
            $resultado .= "<tr><td>$numero x $i</td><td>" . ($numero * $i) . "</td></tr>";
        }
        $resultado .= "</table>";
        return $resultado;
    }
}

$resultado = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = intval($_POST['numero']);
    $tabla = new Tablas();
    $resultado = $tabla->generarTabla($numero);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tablas de Multiplicar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Tablas de Multiplicar</h1>
    <form method="POST">
        <label for="numero">Elige un número (1-10):</label>
        <input type="number" name="numero" id="numero" min="1" max="10" required>
        <button type="submit">Generar</button>
    </form>
    <div class="resultado"><?= $resultado ?></div>
    <a href="index.php">Volver al inicio</a>
</div>
</body>
</html>
