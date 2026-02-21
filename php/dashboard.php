<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

// Configuración de idioma por defecto
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'es'; // Español por defecto
}

// Cambiar idioma si se solicita
if (isset($_GET['lang'])) {
    $idiomas_disponibles = ['es', 'en', 'pt']; // Idiomas disponibles
    $idioma = $_GET['lang'];

    if (in_array($idioma, $idiomas_disponibles)) {
        $_SESSION['lang'] = $idioma;
    }
}

include 'conexion.php';

// Variables para el formulario
$mensaje = '';
$alerta = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si es un registro de horas o salida
    if (isset($_POST['salir'])) {
        session_destroy();
        header("Location: login.html");
        exit;
    }

    // Registrar las horas trabajadas
    $horas = $_POST['horas'];
    $fecha = $_POST['fecha'];
    $user_id = $_SESSION['user_id'];

    // Calcular las horas extras
    $horas_extra = 0;
    if ($horas > 8) {
        $horas_extra = $horas - 8;
        $alerta = "¡Has trabajado $horas_extra horas extra!";
    }

    // Insertar las horas trabajadas y las horas extras en la base de datos
    $sql = "INSERT INTO horas_trabajadas (user_id, horas, fecha, horas_extra) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("idsd", $user_id, $horas, $fecha, $horas_extra);

    if ($stmt->execute()) {
        $mensaje = "Horas registradas con éxito.";
    } else {
        $mensaje = "Error al registrar las horas: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Registro de Horas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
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
        .btn-flotante {
            position: fixed;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 data-lang-es="Bienvenido al Dashboard" data-lang-en="Welcome to the Dashboard" data-lang-pt="Bem-vindo ao Dashboard">Bienvenido al Dashboard</h2>

        <!-- Mostrar mensaje de error o éxito -->
        <?php if ($mensaje) { ?>
            <div class="alert <?php echo strpos($mensaje, 'éxito') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php } ?>

        <!-- Enviar alerta de voz si hay una alerta -->
        <?php if ($alerta != '') { ?>
            <script>
                const alerta = "<?php echo $alerta; ?>";
                alert(alerta);

                const speech = new SpeechSynthesisUtterance(alerta);
                speech.lang = "es-ES";
                window.speechSynthesis.speak(speech);
            </script>
        <?php } ?>

        <h3 data-lang-es="Registrar horas trabajadas" data-lang-en="Register worked hours" data-lang-pt="Registrar horas trabalhadas">Registrar horas trabajadas</h3>
        <form action="dashboard.php" method="POST">
            <div class="mb-3">
                <label for="horas" class="form-label" data-lang-es="Horas trabajadas:" data-lang-en="Worked hours:" data-lang-pt="Horas trabalhadas:">Horas trabajadas:</label>
                <input type="number" step="0.01" id="horas" name="horas" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="fecha" class="form-label" data-lang-es="Fecha:" data-lang-en="Date:" data-lang-pt="Data:">Fecha:</label>
                <input type="date" id="fecha" name="fecha" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100" data-lang-es="Registrar" data-lang-en="Register" data-lang-pt="Registrar">Registrar</button>
        </form>

        <br>
        <a href="mis_horas.php" class="btn btn-link text-decoration-none" data-lang-es="Ver mis horas trabajadas" data-lang-en="View my worked hours" data-lang-pt="Ver minhas horas trabalhadas">Ver mis horas trabajadas</a>

        <br>
        <form action="perfil.php" method="GET">
            <button type="submit" class="btn btn-secondary w-100" data-lang-es="Mi Perfil" data-lang-en="My Profile" data-lang-pt="Meu Perfil">Mi Perfil</button>
        </form>

        <br>
        <form action="dashboard.php" method="POST">
            <button type="submit" name="salir" class="btn btn-danger w-100" data-lang-es="Salir" data-lang-en="Logout" data-lang-pt="Sair">Salir</button>
        </form>
    </div>

    <!-- Botón flotante de herramientas -->
    <div class="btn-flotante">
        <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                Herramientas
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <li><a class="dropdown-item" href="?lang=es">Español</a></li>
                <li><a class="dropdown-item" href="?lang=en">English</a></li>
                <li><a class="dropdown-item" href="?lang=pt">Português</a></li>
                <li><button class="dropdown-item" type="button" onclick="cambiarFuente()">Cambiar tipo de letra</button></li>
                <li><button class="dropdown-item" type="button" onclick="activarDaltonismo()">Cambiar color para daltonismo</button></li>
            </ul>
        </div>
    </div>

    <script>
        // Cambiar idioma dinámicamente
        const lang = "<?php echo $_SESSION['lang']; ?>";
        document.querySelectorAll('[data-lang-es]').forEach(el => {
            const text = el.getAttribute(`data-lang-${lang}`);
            if (text) {
                el.innerText = text;
            }
        });

        // Cambiar fuente
        function cambiarFuente() {
            document.body.style.fontFamily = document.body.style.fontFamily === 'Arial' ? 'Roboto, sans-serif' : 'Arial';
        }

        // Activar daltonismo
        function activarDaltonismo() {
            document.body.style.filter = document.body.style.filter === 'grayscale(100%)' ? 'none' : 'grayscale(100%)';
        }
    </script>
</body>
</html>
