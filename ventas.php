<?php
include("conexion.php");

$sql = mysqli_query($conn,"SELECT * FROM ventas");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ventas</title>

    <link rel="stylesheet" href="estilo.css">
</head>

<body>

<div class="ventas-container">

    <h1 class="ventas-title">Ventas registradas</h1>

    <div class="ventas-card">

        <table class="ventas-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Propiedad</th>
                    <th>Valor</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>

                <?php while($v = mysqli_fetch_assoc($sql)){ ?>
                <tr>
                    <td><?= $v['id_venta'] ?></td>
                    <td><?= $v['propiedad'] ?></td>
                    <td>$<?= $v['valor_propiedad'] ?></td>
                    <td>
                        <span class="estado <?= strtolower($v['estado'] ?? 'vendida') ?>">
                            <?= $v['estado'] ?? 'vendida' ?>
                        </span>
                    </td>
                </tr>
                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>