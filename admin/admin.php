<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../php/conexion.php");

// Participantes
$sql_participantes = "SELECT nombre, apellido, correo, telefono, institucion, comprobante FROM participantes";
$res_participantes = mysqli_query($conn, $sql_participantes);

// Ponentes
$sql_ponentes = "SELECT nombre, apellido, correo, telefono, institucion, tipo, archivo FROM ponentes";
$res_ponentes = mysqli_query($conn, $sql_ponentes);

// Totales
$total_participantes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM participantes"))['total'];
$total_ponentes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM ponentes"))['total'];

$total_asistentes = $total_participantes + $total_ponentes;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    <link href="../admin/stylesAdmin.css" rel="stylesheet">
</head>
<body>

<div class="usuario-menu">
    <div class="usuario-btn" tabindex="0">
        👤 <?= $_SESSION['usuario'] ?>
    </div>
    <div class="menu-dropdown">
        <a href="logout.php">Cerrar sesión</a>
    </div>
</div>

<div class="container">

    <div class="card">
        <h2>👥 Participantes</h2>
        <table>
            <tr>
                <th>Nombre</th><th>Apellido</th><th>Correo</th><th>Teléfono</th><th>Institución</th><th>Comprobante</th>
            </tr>

            <?php while($p = mysqli_fetch_assoc($res_participantes)){ ?>
            <tr>
                <td><?= $p['nombre'] ?></td>
                <td><?= $p['apellido'] ?></td>
                <td><?= $p['correo'] ?></td>
                <td><?= $p['telefono'] ?></td>
                <td><?= $p['institucion'] ?></td>
                <td><a href="uploads/<?= $p['comprobante'] ?>" target="_blank">Ver</a></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div class="card">
        <h2>🎤 Ponentes</h2>
        <table>
            <tr>
                <th>Nombre</th><th>Apellido</th><th>Correo</th><th>Teléfono</th><th>Institución</th><th>Tipo</th><th>Archivo</th>
            </tr>

            <?php while($po = mysqli_fetch_assoc($res_ponentes)){ ?>
            <tr>
                <td><?= $po['nombre'] ?></td>
                <td><?= $po['apellido'] ?></td>
                <td><?= $po['correo'] ?></td>
                <td><?= $po['telefono'] ?></td>
                <td><?= $po['institucion'] ?></td>
                <td><?= $po['tipo'] ?></td>
                <td><a href="uploads/<?= $po['archivo'] ?>" target="_blank">Ver</a></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div class="total">
        Total de asistentes: <?= $total_asistentes ?>
    </div>

</div>

</body>
</html>