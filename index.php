<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Inmobiliaria</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

<div class="home-container">

    <h1 class="home-title">Sistema de Comisiones</h1>

    <p class="home-subtitle">Panel de gestión inmobiliaria</p>

    <div class="home-grid">

        <a href="ventas.php" class="home-card">
            <h2>Ventas</h2>
            <p>Ver todas las operaciones registradas</p>
        </a>

        <a href="agregar_venta.php" class="home-card">
            <h2>Nueva venta</h2>
            <p>Registrar una nueva propiedad vendida</p>
        </a>

        <a href="liquidacion.php" class="home-card">
            <h2>Liquidación</h2>
            <p>Calcular comisiones por agente</p>
        </a>

    </div>

</div>

</body>
</html>