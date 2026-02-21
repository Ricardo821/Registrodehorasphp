<?php
$servername = "localhost";
$username = "root"; // Cambia si tu usuario de MySQL es diferente
$password = ""; // Cambia si tienes una contraseña en MySQL
$database = "sistema_registro";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}
?>
