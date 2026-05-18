<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../php/conexion.php"); // tu archivo de conexión a la BD

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    // Buscar el usuario en la tabla admin
    $sql = "SELECT * FROM admin WHERE usuario = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $usuario);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Comparación directa porque guardas la contraseña en texto plano
        if ($contrasena === $row['contrasena']) {
            $_SESSION['admin'] = true;
            $_SESSION['usuario'] = $usuario;
            header("Location: admin.php");
            exit();
        } else {
            header("Location: login.html?error=contraseña");
            exit();
        }
    } else {
        header("Location: login.html?error=usuario");
        exit();
    }
}
?>