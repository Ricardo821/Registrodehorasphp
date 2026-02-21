<?php
session_start();
include 'conexion.php';

// Inicializar la variable para evitar errores de "undefined"
$mensaje = '';

if (!isset($_SESSION['correo_recuperacion'])) {
    header("Location: recuperar_password.php");
    exit;
}

$correo = $_SESSION['correo_recuperacion'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nueva_password'])) {
    $nueva_password = password_hash($_POST['nueva_password'], PASSWORD_DEFAULT);

    // Actualizar la contraseña en la base de datos
    $sql = "UPDATE usuarios SET contrasena = ? WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nueva_password, $correo);

    if ($stmt->execute()) {
        $mensaje = "Contraseña actualizada con éxito.";
        session_destroy(); // Finalizar sesión de recuperación
    } else {
        $mensaje = "Error al actualizar la contraseña.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@600&display=swap">
    <style>
        /* Estilos generales */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2 {
            font-family: 'Poppins', sans-serif;
            color: #3e8a56;
            margin-bottom: 20px;
        }

        label {
            display: block;
            text-align: left;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input {
            width: 90%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 18px;
            top: 35%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        .btn {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn-primary {
            background-color: #4a90e2;
            color: white;
        }

        .btn-primary:hover {
            background-color: #357ab7;
        }

        .message {
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .login-link {
            margin-top: 10px;
            display: block;
            color: #4a90e2;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Cambiar Contraseña</h2>

        <?php if (!empty($mensaje)): ?>
            <p class="message <?php echo (strpos($mensaje, 'éxito') !== false) ? 'success' : 'error'; ?>">
                <?php echo $mensaje; ?>
            </p>
        <?php endif; ?>

        <?php if (empty($mensaje) || strpos($mensaje, 'éxito') === false): ?>
            <form action="cambiar_password.php" method="POST">
                <label for="nueva_password">Nueva Contraseña:</label>
                <div class="password-container">
                    <input type="password" id="nueva_password" name="nueva_password" required>
                    <span class="toggle-password" onclick="togglePassword()">👁️</span>
                </div>

                <button type="submit" class="btn btn-primary">Actualizar Contraseña</button>
            </form>
        <?php endif; ?>

        <a href="login.html" class="login-link">Volver al Inicio de Sesión</a>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('nueva_password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
            }
        }
    </script>
</body>
</html>
