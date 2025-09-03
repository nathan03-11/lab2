<?php
class Probabilidad {
    private function factorial($n) {
        return ($n <= 1) ? 1 : $n * $this->factorial($n - 1);
    }

    public function calcularProbabilidad() {
        $combinaciones = $this->factorial(48) / ($this->factorial(5) * $this->factorial(48 - 5));
        $probabilidad = 1 / $combinaciones;
        return [
            'combinaciones' => number_format($combinaciones, 0, ',', '.'),
            'probabilidad'  => number_format($probabilidad, 10)
        ];
    }
}

$datos = null;
$numeros = [];
$mensajeError = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    for ($i = 1; $i <= 5; $i++) {
        $num = intval($_POST["num$i"]);
        if ($num < 1 || $num > 48) $mensajeError = "Los números deben estar entre 1 y 48.";
        if (in_array($num, $numeros)) $mensajeError = "No puede repetir números.";
        $numeros[] = $num;
    }

    if (!$mensajeError) {
        $prob = new Probabilidad();
        $datos = $prob->calcularProbabilidad();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Probabilidad 5 de Oro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Probabilidad de Ganar el 5 de ORO</h1>
    <form method="POST">
        <p>Ingrese 5 números diferentes (del 1 al 48):</p>
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <label for="num<?= $i ?>">Número <?= $i ?>:</label>
            <input type="number" name="num<?= $i ?>" id="num<?= $i ?>" min="1" max="48" required>
        <?php endfor; ?>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($mensajeError): ?>
        <div class="error"><?= $mensajeError ?></div>
    <?php elseif ($datos): ?>
        <div class="resultado">
            <p><strong>Tus números:</strong> <?= implode(', ', $numeros) ?></p>
            <p><strong>Combinaciones posibles:</strong> <?= $datos['combinaciones'] ?></p>
            <p><strong>Probabilidad de ganar:</strong> <?= $datos['probabilidad'] ?></p>
        </div>
    <?php endif; ?>

    <a href="index.php">Volver al inicio</a>
</div>
</body>
</html>
