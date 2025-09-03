<?php
class Factorial {
    public function calcular($n) {
        if ($n < 0) return "No existe factorial para números negativos";
        return ($n <= 1) ? 1 : $n * $this->calcular($n - 1);
    }
}

$resultado = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = intval($_POST['numero']);
    $fact = new Factorial();
    $resultado = "El factorial de $numero es: " . $fact->calcular($numero);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Factorial</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Cálculo de Factorial</h1>
    <form method="POST">
        <label for="numero">Ingrese un número:</label>
        <input type="number" name="numero" id="numero" min="0" required>
        <button type="submit">Calcular</button>
    </form>
    <div class="resultado"><?= $resultado ?></div>
    <a href="index.php">Volver al inicio</a>
</div>
</body>
</html>
