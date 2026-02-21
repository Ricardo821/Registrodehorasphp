<?php
session_start();

// Verificar si el usuario ha iniciado sesión y si tiene el rol de administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.html");
    exit;
}

include 'conexion.php';

// Inicializar la variable $mensaje
$mensaje = '';  
$worker_id = null;
$fechas = [];
$horas = [];
$horas_extra = [];

$sql = "SELECT u.id, u.nombre, u.correo, h.horas, h.horas_extra, h.fecha 
        FROM usuarios u
        LEFT JOIN horas_trabajadas h ON u.id = h.user_id
        ORDER BY u.id, h.fecha DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['buscar'])) {
    $worker_id = $_POST['worker_id'];
    $sql = "SELECT h.horas, h.horas_extra, h.fecha 
            FROM horas_trabajadas h
            WHERE h.user_id = ?
            ORDER BY h.fecha DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $worker_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fechas[] = $row['fecha'];
            $horas[] = $row['horas'];
            $horas_extra[] = $row['horas_extra'];
        }
    } else {
        $mensaje = "No se encontraron datos para este trabajador.";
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
    <title>Panel de Administrador</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        }
        h2 {
            font-family: 'Poppins', sans-serif;
            color: #4c5c68;
        }
        .table {
            color: #333;
        }
        .btn-primary {
            background-color: #5c6bc0;
            border: none;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #3949ab;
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
        .alert {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        .chart-container {
            margin-top: 30px;
        }
        .table th, .table td {
            text-align: center;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #ddd;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
    <div class="container text-center">        
        <h2>Panel de Administrador</h2>
        <form action="admin_dashboard.php" method="POST" class="my-4">
    <label for="worker_id" class="form-label">ID del Trabajador:</label>
    <input 
        type="number" 
        id="worker_id" 
        name="worker_id" 
        class="form-control w-50 mx-auto" 
        required 
        title="Introduce el ID del trabajador que deseas buscar.">
    <button 
        type="submit" 
        name="buscar" 
        class="btn btn-primary mt-3 w-50" 
        title="Haz clic aquí para buscar las horas trabajadas del trabajador.">Buscar</button>
</form>

        <!-- Mostrar mensaje de error si existe -->
        <?php if ($mensaje) { ?>
            <div class="alert alert-danger">
                <?php echo $mensaje; ?>
            </div>
        <?php } ?>

        <?php if (!empty($fechas)) { ?>
            <h3 class="mt-4">Horas trabajadas del trabajador con ID: <?php echo $worker_id; ?></h3>
            <table class="table table-bordered mt-3 mx-auto" style="width: 80%;">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Horas Trabajadas</th>
                        <th>Horas Extras</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($fechas); $i++) {
                        echo "<tr><td>{$fechas[$i]}</td><td>{$horas[$i]}</td><td>{$horas_extra[$i]}</td></tr>";
                    } ?>
                </tbody>
            </table>
            <div class="chart-container">
                <canvas id="graficoHoras" width="600" height="300"></canvas>
            </div>
            <script>
                var ctx = document.getElementById('graficoHoras').getContext('2d');
                var graficoHoras = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($fechas); ?>,
                        datasets: [{
                            label: 'Horas Trabajadas',
                            data: <?php echo json_encode($horas); ?>,
                            borderColor: 'rgba(75, 192, 192, 1)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            fill: false
                        }, {
                            label: 'Horas Extras',
                            data: <?php echo json_encode($horas_extra); ?>,
                            borderColor: 'rgba(255, 99, 132, 1)',
                            backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            fill: false
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            </script>
        <?php } ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
