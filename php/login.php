<?php 
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    // Consulta para verificar el correo y la contraseña
    $sql = "SELECT id, nombre, correo, contrasena, rol FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verificar la contraseña
        if (password_verify($contrasena, $row['contrasena'])) {
            // Iniciar la sesión y guardar los datos del usuario
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nombre'] = $row['nombre'];
            $_SESSION['correo'] = $row['correo'];
            $_SESSION['rol'] = $row['rol'];  // Guardar el rol (admin o user)

            // Redirigir según el rol
            if ($_SESSION['rol'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;
        } else {
            // Mostrar una alerta de contraseña incorrecta
            echo "<script>alert('Contraseña incorrecta.');</script>";
        }
    } else {
        // Mostrar una alerta de usuario no encontrado
        echo "<script>alert('Usuario no encontrado.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
