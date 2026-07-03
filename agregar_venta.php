<?php
include("conexion.php");
include("funciones.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(!isset($_POST['valor']) || empty($_POST['valor'])){
        die("No se recibió el valor de la propiedad");
    }

    $valor = $_POST['valor'];

    $comision = calcularComision($valor);

    $sql = "INSERT INTO ventas (valor_propiedad, comision)
            VALUES ($valor, $comision)";

    mysqli_query($conn, $sql);

    echo "<script>alert('Venta registrada correctamente'); window.location='agregar_venta.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Venta</title>

    <!-- LINK CSS -->
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

<form method="POST" class="venta-form">

    <div class="venta-card">

        <h2 class="venta-title">Nueva venta</h2>

        <input 
            class="venta-input"
            name="id_agente" 
            placeholder="ID agente"
        >

        <input 
            class="venta-input"
            name="propiedad" 
            placeholder="Propiedad"
        >

        <input 
            class="venta-input"
            name="valor" 
            placeholder="Valor de la propiedad"
        >

        <button class="venta-btn" type="submit">
            Guardar venta
        </button>

    </div>

</form>

</body>
</html>