<?php
session_start();
include 'conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador') {
    header("Location: login.php");
    exit();
}

// Obtener estadísticas
$sql_stats = [
    'usuarios' => "SELECT COUNT(*) as total FROM usuarios",
    'buses' => "SELECT COUNT(*) as total FROM buses",
    'reclamos' => "SELECT COUNT(*) as total FROM reclamos",
    'viajes' => "SELECT COUNT(*) as total FROM viajes",
    'asignaciones_activas' => "SELECT COUNT(*) as total FROM asignaciones WHERE estado = 'Activa'"
];

$estadisticas = [];
foreach ($sql_stats as $key => $sql) {
    $result = $conexion->query($sql);
    $estadisticas[$key] = $result->fetch_assoc()['total'];
}

// Reclamos por estado
$sql_reclamos_estado = "SELECT estado, COUNT(*) as total FROM reclamos GROUP BY estado";
$reclamos_estado_result = $conexion->query($sql_reclamos_estado);
$reclamos_estado = [];
$total_reclamos = $estadisticas['reclamos'];

while($reclamo = $reclamos_estado_result->fetch_assoc()) {
    $porcentaje = $total_reclamos > 0 ? round(($reclamo['total'] / $total_reclamos) * 100, 1) : 0;
    $reclamos_estado[] = [
        'estado' => $reclamo['estado'],
        'total' => $reclamo['total'],
        'porcentaje' => $porcentaje
    ];
}

// Viajes por mes (últimos 6 meses)
$sql_viajes_mes = "SELECT 
    DATE_FORMAT(fecha_salida, '%Y-%m') as mes,
    COUNT(*) as total
    FROM viajes 
    WHERE fecha_salida >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY mes 
    ORDER BY mes DESC 
    LIMIT 6";
$viajes_mes = $conexion->query($sql_viajes_mes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Reportes y Estadísticas</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .navbar-custom {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        }
        .card-custom {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .stat-card {
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }
        .progress {
            height: 8px;
        }
        .chart-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="bi bi-bus-front me-2"></i>ATPE
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle me-1"></i><?php echo $_SESSION['nombre']; ?>
                </span>
                <a class="nav-link" href="logout.php">
                    <i class="bi bi-box-arrow-right me-1"></i>Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold text-primary">
                    <i class="bi bi-graph-up me-2"></i>Reportes y Estadísticas
                </h1>
                <p class="text-muted">Métricas y análisis del sistema ATPE</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-left me-1"></i>Dashboard
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-3 mb-5">
            <div class="col-md-2 col-6">
                <div class="card card-custom stat-card text-center">
                    <div class="card-body">
                        <div class="text-primary mb-2">
                            <i class="bi bi-people-fill" style="font-size: 2rem;"></i>
                        </div>
                        <h3 class="fw-bold"><?php echo $estadisticas['usuarios']; ?></h3>
                        <p class="mb-0 text-muted small">Usuarios</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6">
                <div class="card card-custom stat-card text-center">
                    <div class="card-body">
                        <div class="text-success mb-2">
                            <i class="bi bi-bus-front" style="font-size: 2rem;"></i>
                        </div>
                        <h3 class="fw-bold"><?php echo $estadisticas['buses']; ?></h3>
                        <p class="mb-0 text-muted small">Buses</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6">
                <div class="card card-custom stat-card text-center">
                    <div class="card-body">
                        <div class="text-warning mb-2">
                            <i class="bi bi-chat-dots" style="font-size: 2rem;"></i>
                        </div>
                        <h3 class="fw-bold"><?php echo $estadisticas['reclamos']; ?></h3>
                        <p class="mb-0 text-muted small">Reclamos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6">
                <div class="card card-custom stat-card text-center">
                    <div class="card-body">
                        <div class="text-info mb-2">
                            <i class="bi bi-geo-alt" style="font-size: 2rem;"></i>
                        </div>
                        <h3 class="fw-bold"><?php echo $estadisticas['viajes']; ?></h3>
                        <p class="mb-0 text-muted small">Viajes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6">
                <div class="card card-custom stat-card text-center">
                    <div class="card-body">
                        <div class="text-danger mb-2">
                            <i class="bi bi-lightning-charge" style="font-size: 2rem;"></i>
                        </div>
                        <h3 class="fw-bold"><?php echo $estadisticas['asignaciones_activas']; ?></h3>
                        <p class="mb-0 text-muted small">Activas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6">
                <div class="card card-custom stat-card text-center">
                    <div class="card-body">
                        <div class="text-secondary mb-2">
                            <i class="bi bi-percent" style="font-size: 2rem;"></i>
                        </div>
                        <h3 class="fw-bold"><?php echo $total_reclamos > 0 ? round(($estadisticas['asignaciones_activas'] / $estadisticas['buses']) * 100, 0) : 0; ?>%</h3>
                        <p class="mb-0 text-muted small">Ocupación</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Reclamos por Estado -->
            <div class="col-lg-6">
                <div class="card card-custom h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-pie-chart me-2"></i>Reclamos por Estado
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($total_reclamos > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Estado</th>
                                            <th>Cantidad</th>
                                            <th>Porcentaje</th>
                                            <th>Progreso</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($reclamos_estado as $reclamo): 
                                            $color_class = '';
                                            switch($reclamo['estado']) {
                                                case 'Pendiente': $color_class = 'bg-warning'; break;
                                                case 'Sin resolver': $color_class = 'bg-danger'; break;
                                                case 'Resuelto': $color_class = 'bg-success'; break;
                                            }
                                        ?>
                                        <tr>
                                            <td>
                                                <span class="badge <?php echo $color_class; ?>">
                                                    <?php echo $reclamo['estado']; ?>
                                                </span>
                                            </td>
                                            <td class="fw-bold"><?php echo $reclamo['total']; ?></td>
                                            <td class="fw-bold text-primary"><?php echo $reclamo['porcentaje']; ?>%</td>
                                            <td style="width: 40%;">
                                                <div class="progress">
                                                    <div class="progress-bar <?php echo $color_class; ?>" 
                                                         role="progressbar" 
                                                         style="width: <?php echo $reclamo['porcentaje']; ?>%"
                                                         aria-valuenow="<?php echo $reclamo['porcentaje']; ?>" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot class="table-secondary">
                                        <tr>
                                            <td><strong>Total</strong></td>
                                            <td><strong><?php echo $total_reclamos; ?></strong></td>
                                            <td><strong>100%</strong></td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="bi bi-inbox display-1 text-muted"></i>
                                <p class="text-muted mt-3">No hay reclamos registrados</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Viajes por Mes -->
            <div class="col-lg-6">
                <div class="card card-custom h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-bar-chart me-2"></i>Viajes por Mes (Últimos 6 meses)
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($viajes_mes->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Mes</th>
                                            <th>Viajes</th>
                                            <th>Gráfico</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $max_viajes = 0;
                                        $viajes_data = [];
                                        while($mes = $viajes_mes->fetch_assoc()) {
                                            $viajes_data[] = $mes;
                                            if ($mes['total'] > $max_viajes) {
                                                $max_viajes = $mes['total'];
                                            }
                                        }
                                        foreach($viajes_data as $mes): 
                                            $ancho = $max_viajes > 0 ? ($mes['total'] / $max_viajes) * 100 : 0;
                                        ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo date('F Y', strtotime($mes['mes'] . '-01')); ?></strong>
                                            </td>
                                            <td class="fw-bold text-success"><?php echo $mes['total']; ?></td>
                                            <td style="width: 50%;">
                                                <div class="d-flex align-items-center">
                                                    <div class="chart-bar me-2" 
                                                         style="width: <?php echo $ancho; ?>%; height: 20px;">
                                                    </div>
                                                    <small class="text-muted"><?php echo $mes['total']; ?></small>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="bi bi-calendar-x display-1 text-muted"></i>
                                <p class="text-muted mt-3">No hay viajes registrados en los últimos 6 meses</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Navigation -->
        <div class="d-flex justify-content-between mt-4">
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver al Dashboard
            </a>
            <div>
                <a href="admin_usuarios.php" class="btn btn-primary me-2">
                    <i class="bi bi-people me-1"></i>Gestión de Usuarios
                </a>
                <a href="ver_reclamos.php" class="btn btn-info">
                    <i class="bi bi-chat-dots me-1"></i>Ver Reclamos
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>