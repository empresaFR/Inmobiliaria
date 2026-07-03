<?php
include("conexion.php");
include("funciones.php");

$result = mysqli_query($conn, "SELECT * FROM ventas");

$totalComisiones = 0;

while($venta = mysqli_fetch_assoc($result)){

    $comision = calcularComision($venta['valor_propiedad']);

    $totalComisiones += $comision;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Liquidación</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

<div class="liq-container">

    <h1 class="liq-title">Liquidación de Comisiones</h1>

    <div class="liq-card">

        <p class="liq-label">Total a pagar al agente</p>

        <h2 class="liq-total">
            $<?= $totalComisiones ?>
        </h2>

        <a href="index.php" class="liq-btn">Volver al panel</a>

    </div>

</div>

</body>
</html>