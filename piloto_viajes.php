<?php
session_start();
include 'conexion.php';

// Verificar si es piloto
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Piloto') {
    header("Location: login.php");
    exit();
}

// Obtener viajes del piloto actual
$sql_viajes = "SELECT v.*, b.numero_bus, b.placa, 
               TIMESTAMPDIFF(MINUTE, v.fecha_salida, v.fecha_llegada) as duracion_minutos
               FROM viajes v 
               JOIN buses b ON v.id_bus = b.id_bus 
               WHERE v.id_piloto = ? 
               ORDER BY v.fecha_salida DESC";
$stmt = $conexion->prepare($sql_viajes);
$stmt->bind_param("i", $_SESSION['id_usuario']);
$stmt->execute();
$viajes = $stmt->get_result();

// Obtener bus asignado actualmente
$sql_bus_actual = "SELECT b.* FROM asignaciones a 
                  JOIN buses b ON a.id_bus = b.id_bus 
                  WHERE a.id_piloto = ? AND a.estado = 'Activa' 
                  LIMIT 1";
$stmt_bus = $conexion->prepare($sql_bus_actual);
$stmt_bus->bind_param("i", $_SESSION['id_usuario']);
$stmt_bus->execute();
$bus_actual = $stmt_bus->get_result()->fetch_assoc();

// Procesar inicio/fin de viaje
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['iniciar_viaje']) && $bus_actual) {
        // Iniciar nuevo viaje
        $sql = "INSERT INTO viajes (id_bus, id_piloto, fecha_salida, estado_viaje) VALUES (?, ?, NOW(), 'En curso')";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ii", $bus_actual['id_bus'], $_SESSION['id_usuario']);
        $stmt->execute();
        
        // Actualizar ubicación del bus a "En ruta"
        $sql_ubicacion = "UPDATE buses SET ubicacion_actual = 'En ruta' WHERE id_bus = ?";
        $stmt_ubicacion = $conexion->prepare($sql_ubicacion);
        $stmt_ubicacion->bind_param("i", $bus_actual['id_bus']);
        $stmt_ubicacion->execute();
        
        header("Location: piloto_viajes.php");
        exit();
        
    } elseif (isset($_POST['finalizar_viaje'])) {
        // Finalizar viaje en curso
        $id_viaje = $_POST['id_viaje'];
        
        $sql = "UPDATE viajes SET fecha_llegada = NOW(), estado_viaje = 'Finalizado' WHERE id_viaje = ? AND estado_viaje = 'En curso'";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_viaje);
        $stmt->execute();
        
        // Actualizar ubicación del bus según la ruta final
        $sql_viaje = "SELECT id_bus FROM viajes WHERE id_viaje = ?";
        $stmt_viaje = $conexion->prepare($sql_viaje);
        $stmt_viaje->bind_param("i", $id_viaje);
        $stmt_viaje->execute();
        $viaje_data = $stmt_viaje->get_result()->fetch_assoc();
        
        // Determinar ubicación final (alternar entre Cobán y San Cristóbal)
        $sql_ubicacion_final = "UPDATE buses SET ubicacion_actual = 
                               CASE 
                                   WHEN ubicacion_actual = 'Cobán' THEN 'San Cristóbal'
                                   WHEN ubicacion_actual = 'San Cristóbal' THEN 'Cobán'
                                   ELSE 'Cobán'
                               END
                               WHERE id_bus = ?";
        $stmt_ubicacion = $conexion->prepare($sql_ubicacion_final);
        $stmt_ubicacion->bind_param("i", $viaje_data['id_bus']);
        $stmt_ubicacion->execute();
        
        header("Location: piloto_viajes.php");
        exit();
    }
}

// Verificar si hay viaje en curso
$sql_viaje_curso = "SELECT * FROM viajes WHERE id_piloto = ? AND estado_viaje = 'En curso' LIMIT 1";
$stmt_curso = $conexion->prepare($sql_viaje_curso);
$stmt_curso->bind_param("i", $_SESSION['id_usuario']);
$stmt_curso->execute();
$viaje_en_curso = $stmt_curso->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Mis Viajes</title>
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
        .bus-card {
            border-left: 4px solid #28a745;
        }
        .viaje-curso {
            border-left: 4px solid #ffc107;
        }
        .viaje-finalizado {
            border-left: 4px solid #6c757d;
        }
        .btn-action {
            padding: 10px 20px;
            font-weight: 600;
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
                    <i class="bi bi-journal-check me-2"></i>Mis Viajes
                </h1>
                <p class="text-muted">Historial y gestión de viajes - Piloto</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-left me-1"></i>Dashboard
                </a>
                <a href="piloto_ubicacion.php" class="btn btn-primary">
                    <i class="bi bi-geo-alt me-1"></i>Actualizar Ubicación
                </a>
            </div>
        </div>

        <?php if ($bus_actual): ?>
            <!-- Bus Asignado y Control de Viaje -->
            <div class="card card-custom bus-card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-bus-front me-2"></i>Bus Asignado Actualmente
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <strong>Bus:</strong><br>
                                    <span class="badge bg-primary fs-6"><?php echo $bus_actual['numero_bus']; ?></span>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <strong>Placa:</strong><br>
                                    <span class="badge bg-secondary"><?php echo $bus_actual['placa']; ?></span>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <strong>Ubicación:</strong><br>
                                    <span class="badge bg-info"><?php echo $bus_actual['ubicacion_actual']; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <?php if (!$viaje_en_curso): ?>
                                <form method="POST" action="piloto_viajes.php" class="d-inline">
                                    <button type="submit" name="iniciar_viaje" class="btn btn-success btn-lg btn-action">
                                        <i class="bi bi-play-circle me-2"></i>Iniciar Viaje
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="piloto_viajes.php" class="d-inline">
                                    <input type="hidden" name="id_viaje" value="<?php echo $viaje_en_curso['id_viaje']; ?>">
                                    <button type="submit" name="finalizar_viaje" class="btn btn-danger btn-lg btn-action">
                                        <i class="bi bi-stop-circle me-2"></i>Finalizar Viaje
                                    </button>
                                </form>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>Iniciado: <?php echo date('H:i', strtotime($viaje_en_curso['fecha_salida'])); ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- No Bus Assigned -->
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>No tienes un bus asignado actualmente.</strong> Contacta al administrador.
            </div>
        <?php endif; ?>

        <!-- Historial de Viajes -->
        <div class="card card-custom">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>Historial de Viajes
                    <span class="badge bg-light text-dark ms-2"><?php echo $viajes->num_rows; ?></span>
                </h5>
            </div>
            <div class="card-body">
                <?php if ($viajes->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Bus</th>
                                    <th>Hora Salida</th>
                                    <th>Hora Llegada</th>
                                    <th>Duración</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($viaje = $viajes->fetch_assoc()): 
                                    $estado_class = '';
                                    switch($viaje['estado_viaje']) {
                                        case 'En curso': $estado_class = 'viaje-curso'; break;
                                        case 'Finalizado': $estado_class = 'viaje-finalizado'; break;
                                        case 'Cancelado': $estado_class = ''; break;
                                    }
                                ?>
                                <tr class="<?php echo $estado_class; ?>">
                                    <td>
                                        <strong><?php echo date('d/m/Y', strtotime($viaje['fecha_salida'])); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo $viaje['numero_bus']; ?></span><br>
                                        <small class="text-muted"><?php echo $viaje['placa']; ?></small>
                                    </td>
                                    <td>
                                        <i class="bi bi-arrow-up-right text-success"></i>
                                        <?php echo date('H:i', strtotime($viaje['fecha_salida'])); ?>
                                    </td>
                                    <td>
                                        <?php if ($viaje['fecha_llegada']): ?>
                                            <i class="bi bi-flag-fill text-primary"></i>
                                            <?php echo date('H:i', strtotime($viaje['fecha_llegada'])); ?>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">En curso</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($viaje['duracion_minutos']): ?>
                                            <span class="badge bg-info">
                                                <?php echo floor($viaje['duracion_minutos'] / 60); ?>h 
                                                <?php echo $viaje['duracion_minutos'] % 60; ?>m
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $badge_class = '';
                                        switch($viaje['estado_viaje']) {
                                            case 'En curso': $badge_class = 'bg-success'; break;
                                            case 'Finalizado': $badge_class = 'bg-secondary'; break;
                                            case 'Cancelado': $badge_class = 'bg-danger'; break;
                                        }
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?>">
                                            <?php echo $viaje['estado_viaje']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-journal-x display-1 text-muted"></i>
                        <h5 class="text-muted mt-3">No hay viajes registrados</h5>
                        <p class="text-muted">Inicia tu primer viaje cuando tengas un bus asignado</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Navigation -->
        <div class="d-flex justify-content-between mt-4">
            <a href="piloto_ubicacion.php" class="btn btn-outline-primary">
                <i class="bi bi-geo-alt me-1"></i>Actualizar Ubicación
            </a>
            <div>
                <a href="dashboard.php" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left me-1"></i>Volver al Dashboard
                </a>
                <a href="logout.php" class="btn btn-outline-danger">
                    <i class="bi bi-box-arrow-right me-1"></i>Cerrar Sesión
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>