<?php
$host_name = 'db5020258238.hosting-data.io';
$database = 'dbs15575572';
$user_name = 'dbu5416550';
$password = 'pwebEquipo5';
$conn = new mysqli($host_name, $user_name, $password, $database);
    if($conn->connect_error){
        die("Error de conexión: " . $conn->connect_error);
    }
?>