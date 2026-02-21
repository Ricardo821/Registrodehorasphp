<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

include 'conexion.php';

// Obtener los datos del usuario
$user_id = $_SESSION['user_id'];
$sql = "SELECT nombre, correo, foto_perfil FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $usuario = $result->fetch_assoc();
} else {
    $mensaje = "No se pudo obtener la información del usuario.";
}

// Manejar la subida de la foto de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $foto = $_FILES['foto_perfil'];

    if ($foto['error'] === UPLOAD_ERR_OK) {
        $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
        $extension = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

        if (in_array($extension, $extensiones_permitidas)) {
            $ruta_destino = 'uploads/' . uniqid('perfil_') . '.' . $extension;

            if (move_uploaded_file($foto['tmp_name'], $ruta_destino)) {
                // Actualizar la ruta de la foto en la base de datos
                $sql_foto = "UPDATE usuarios SET foto_perfil = ? WHERE id = ?";
                $stmt_foto = $conn->prepare($sql_foto);
                $stmt_foto->bind_param("si", $ruta_destino, $user_id);

                if ($stmt_foto->execute()) {
                    $mensaje = "Foto de perfil actualizada con éxito.";
                    $usuario['foto_perfil'] = $ruta_destino; // Actualizar localmente
                } else {
                    $mensaje = "Error al actualizar la foto de perfil en la base de datos.";
                }
            } else {
                $mensaje = "Error al subir la foto de perfil.";
            }
        } else {
            $mensaje = "Formato de imagen no permitido. Usa JPG, PNG o GIF.";
        }
    } else {
        $mensaje = "Error al cargar la foto. Inténtalo de nuevo.";
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil del Usuario</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@600&display=swap">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h2 {
            font-family: 'Poppins', sans-serif;
            color: #3e8a56;
            margin-bottom: 20px;
        }
        p {
            font-size: 16px;
            color: #333;
            line-height: 1.5;
        }
        .btn {
            padding: 10px 20px;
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
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        .btn-danger:hover {
            background-color: #c0392b;
        }
        .alert {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .file-input {
            margin: 10px 0;
        }
        a {
            color: #4a90e2;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mi Perfil</h2>

        <?php if (isset($mensaje)) { ?>
            <div class="alert"><?php echo $mensaje; ?></div>
        <?php } ?>

        <?php if (!empty($usuario['foto_perfil'])) { ?>
            <img src="<?php echo htmlspecialchars($usuario['foto_perfil']); ?>" alt="Foto de Perfil">
        <?php } else { ?>
            <img src="default-profile.png" alt="Foto de Perfil">
        <?php } ?>

        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($usuario['nombre']); ?></p>
        <p><strong>Correo:</strong> <?php echo htmlspecialchars($usuario['correo']); ?></p>

        <!-- Formulario para subir foto de perfil -->
        <form action="perfil.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="foto_perfil" class="file-input" accept="image/*">
            <button type="submit" class="btn btn-primary">Actualizar Foto de Perfil</button>
        </form>

        <br>

        <!-- Botón para cambiar contraseña -->
        <form action="cambiar_password.php" method="GET">
            <button type="submit" class="btn btn-primary">Cambiar Contraseña</button>
        </form>

        <br>

        <!-- Botón para borrar la cuenta -->
        <form action="perfil.php" method="POST">
            <button type="submit" name="borrar_cuenta" class="btn btn-danger" 
                    onclick="return confirm('¿Estás seguro de que deseas borrar tu cuenta? Esta acción no se puede deshacer.')">
                Borrar Cuenta
            </button>
        </form>

        <br>
        <a href="dashboard.php">Volver al Dashboard</a>
    </div>
</body>
</html>
