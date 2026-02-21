<?php
session_start();

// Verificar si el usuario ha iniciado sesión y es administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.html");
    exit;
}

include 'conexion.php';

// Manejo de eliminación de usuarios
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['eliminar'])) {
    $user_id = $_POST['user_id'];

    // Iniciar transacción
    $conn->begin_transaction();

    try {
        // Eliminar las horas trabajadas asociadas al usuario
        $sql_horas = "DELETE FROM horas_trabajadas WHERE user_id = ?";
        $stmt_horas = $conn->prepare($sql_horas);
        $stmt_horas->bind_param("i", $user_id);
        $stmt_horas->execute();

        // Eliminar al usuario
        $sql_usuario = "DELETE FROM usuarios WHERE id = ?";
        $stmt_usuario = $conn->prepare($sql_usuario);
        $stmt_usuario->bind_param("i", $user_id);
        $stmt_usuario->execute();

        // Confirmar transacción
        $conn->commit();

        $mensaje = "Usuario eliminado correctamente.";
    } catch (Exception $e) {
        // Revertir la transacción si hay un error
        $conn->rollback();
        $mensaje = "Error al eliminar usuario: " . $e->getMessage();
    }
}

// Obtener la lista de usuarios
$sql = "SELECT id, nombre, correo FROM usuarios";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Usuarios</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fc;
            font-family: 'Roboto', sans-serif;
            color: #333;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 50px auto;
        }
        h2 {
            font-family: 'Poppins', sans-serif;
            color: #4c5c68;
        }
        .btn-primary {
            background-color: #5c6bc0;
            border: none;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #3949ab;
        }
        .alert {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        .form-control {
            border-radius: 8px;
            box-shadow: none;
            border: 1px solid #ddd;
        }
        .form-control:focus {
            border-color: #5c6bc0;
            box-shadow: 0 0 5px rgba(92, 107, 192, 0.5);
        }
        .form-select {
            border-radius: 8px;
            box-shadow: none;
            border: 1px solid #ddd;
        }
        .form-select:focus {
            border-color: #5c6bc0;
            box-shadow: 0 0 5px rgba(92, 107, 192, 0.5);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Eliminar Usuario</h2>

        <!-- Mostrar mensaje de error o éxito -->
        <?php if (isset($mensaje)) { ?>
            <div class="alert <?php echo strpos($mensaje, 'correctamente') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php } ?>

        <form action="eliminar_usuarios.php" method="POST">
            <div class="mb-3">
                <label for="user_id" class="form-label">Seleccionar Usuario:</label>
                <select name="user_id" id="user_id" class="form-select" required>
                    <option value="">Seleccione un usuario</option>
                    <?php
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['id']}'>{$row['nombre']} ({$row['correo']})</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" name="eliminar" class="btn btn-primary w-100" onclick="return confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.')">
                Eliminar Usuario
            </button>
        </form>

        <br>
        <a href="admin_dashboard.php" class="btn btn-link text-decoration-none">Volver al Panel de Administrador</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
