<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

    // Preparar e insertar los datos
    $sql = "INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nombre, $correo, $contrasena);

    if ($stmt->execute()) {
        // Registro exitoso: redirige al login
        header("Location: login.html");
        exit; // Asegura que el script se detenga después de la redirección
    } else {
        echo "Error en el registro: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
