<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

include 'conexion.php';

// Obtener las horas trabajadas del usuario que ha iniciado sesión
$user_id = $_SESSION['user_id'];
$sql = "SELECT h.horas, h.horas_extra, h.fecha 
        FROM horas_trabajadas h
        WHERE h.user_id = ?
        ORDER BY h.fecha DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Arreglos para almacenar los datos del gráfico y la tabla
$fechas = [];
$horas = [];
$horas_extra = [];

while ($row = $result->fetch_assoc()) {
    $fechas[] = $row['fecha'];
    $horas[] = $row['horas'];
    $horas_extra[] = $row['horas_extra'];
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Horas Trabajadas</title>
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
            max-width: 900px;
            margin: 50px auto;
        }
        h2, h3 {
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
        .table th, .table td {
            vertical-align: middle;
        }
        .table {
            border-radius: 8px;
            box-shadow: none;
            overflow: hidden;
        }
        canvas {
            margin-top: 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mis Horas Trabajadas</h2>

        <!-- Gráfico de horas trabajadas -->
        <canvas id="graficoHoras" width="400" height="200"></canvas>

        <script>
            // Obtener los datos de PHP
            const fechas = <?php echo json_encode($fechas); ?>;
            const horas = <?php echo json_encode($horas); ?>;
            const horas_extra = <?php echo json_encode($horas_extra); ?>;

            // Crear el gráfico
            var ctx = document.getElementById('graficoHoras').getContext('2d');
            var graficoHoras = new Chart(ctx, {
                type: 'bar', // Tipo de gráfico (barras)
                data: {
                    labels: fechas, // Las fechas del eje X
                    datasets: [
                        {
                            label: 'Horas Trabajadas',
                            data: horas, // Las horas trabajadas
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Horas Extras',
                            data: horas_extra, // Las horas extras
                            backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>

        <br><br>

        <!-- Tabla de horas trabajadas -->
        <h3>Tabla de Horas Trabajadas</h3>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Horas Trabajadas</th>
                    <th>Horas Extras</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Mostrar los datos en la tabla
                for ($i = 0; $i < count($fechas); $i++) {
                    echo "<tr>";
                    echo "<td>" . $fechas[$i] . "</td>";
                    echo "<td>" . $horas[$i] . "</td>";
                    echo "<td>" . $horas_extra[$i] . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <br><br>

        <a href="dashboard.php" class="btn btn-primary">Volver al Dashboard</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
