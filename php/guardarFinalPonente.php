<?php
session_start();
include("../php/conexion.php");

// Validar que ya pagó
if (!isset($_SESSION['pago'])) {
    die("Primero debes pagar");
}

// Datos de sesión
$nombre = $_SESSION['nombre'];
$apellido = $_SESSION['apellido'];
$correo = $_SESSION['correo'];
$telefono = $_SESSION['telefono'];
$institucion = $_SESSION['institucion'];
$tipo = $_SESSION['tipo'];

// Archivo subido
$archivoNombre = $_FILES['comprobante']['name'];
$archivoTmp    = $_FILES['comprobante']['tmp_name'];
$archivoTipo = strtolower(pathinfo($archivoNombre, PATHINFO_EXTENSION));

if ($archivoTipo !== 'pdf') {
    die("Solo PDF");
}

$ruta = __DIR__ . "/../uploads/ponencias/" . $archivoNombre;

if (move_uploaded_file($archivoTmp, $ruta)) {

    // 🔴 AQUÍ ES EL INSERT
    $sql = "INSERT INTO ponentes 
    (nombre, apellido, correo, telefono, institucion, tipo, archivo)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss",
        $nombre,
        $apellido,
        $correo,
        $telefono,
        $institucion,
        $tipo,
        $archivoNombre
    );

    if ($stmt->execute()) {
        session_destroy();
        header("Location: ../html/registro-completado.html");
        exit();
    } else {
        echo "❌ Error: " . $stmt->error;
    }
}
?>