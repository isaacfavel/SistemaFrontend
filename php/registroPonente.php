<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION['nombre'] = trim($_POST['nombre']);
    $_SESSION['apellido'] = trim($_POST['apellido']);
    $_SESSION['correo'] = trim($_POST['correo']);
    $_SESSION['telefono'] = trim($_POST['telefono']);
    $_SESSION['institucion'] = trim($_POST['institucion']);
    $_SESSION['tipo'] = $_POST['tipo'];

    // 🔴 NO guardas en BD aún
    // 🔴 NO subes archivo aún

    header("Location: ../html/pago-ponente.html");
    exit();
}
?>