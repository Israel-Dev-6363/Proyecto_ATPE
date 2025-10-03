<?php
session_start();
include 'conexion.php';

// Verificar si es piloto
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Piloto') {
    header("Location: login.php");
    exit();
}

// Obtener bus asignado al piloto actual
$sql_bus_asignado = "SELECT b.*, a.id_asignacion 
                    FROM asignaciones a 
                    JOIN buses b ON a.id_bus = b.id_bus 
                    WHERE a.id_piloto = ? AND a.estado = 'Activa' 
                    LIMIT 1";
$stmt = $conexion->prepare($sql_bus_asignado);
$stmt->bind_param("i", $_SESSION['id_usuario']);
$stmt->execute();
$bus_asignado = $stmt->get_result()->fetch_assoc();

// Procesar cambio de ubicación
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar_ubicacion'])) {
    $nueva_ubicacion = $_POST['ubicacion'];
    
    if ($bus_asignado) {
        // Actualizar ubicación del bus asignado
        $sql = "UPDATE buses SET ubicacion_actual = ? WHERE id_bus = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $nueva_ubicacion, $bus_asignado['id_bus']);
        $stmt->execute();
        
        $mensaje = "Ubicación actualizada correctamente a: " . $nueva_ubicacion;
        
        // Refrescar datos del bus
        $bus_asignado['ubicacion_actual'] = $nueva_ubicacion;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Panel de Piloto</title>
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
        .bus-info-card {
            border-left: 4px solid #28a745;
        }
        .location-card {
            border-left: 4px solid #007bff;
        }
        .btn-custom {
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
                    <i class="bi bi-geo-alt-fill me-2"></i>Actualizar Ubicación
                </h1>
                <p class="text-muted">Panel de control para pilotos - ATPE</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-left me-1"></i>Dashboard
                </a>
                <a href="piloto_viajes.php" class="btn btn-primary">
                    <i class="bi bi-journal-check me-1"></i>Mis Viajes
                </a>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($mensaje)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($bus_asignado): ?>
            <!-- Bus Information -->
            <div class="card card-custom bus-info-card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-bus-front me-2"></i>Mi Bus Asignado
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <i class="bi bi-bus-front display-4 text-success"></i>
                                <h4 class="mt-2"><?php echo $bus_asignado['numero_bus']; ?></h4>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <strong><i class="bi bi-tag me-2"></i>Placa:</strong><br>
                                    <span class="badge bg-secondary fs-6"><?php echo $bus_asignado['placa']; ?></span>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <strong><i class="bi bi-geo-alt me-2"></i>Ubicación Actual:</strong><br>
                                    <span class="badge bg-info fs-6"><?php echo $bus_asignado['ubicacion_actual']; ?></span>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <strong><i class="bi bi-circle-fill me-2"></i>Estado:</strong><br>
                                    <span class="badge bg-success fs-6"><?php echo $bus_asignado['estado']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Location Form -->
            <div class="card card-custom location-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-pin-map me-2"></i>Actualizar Ubicación
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="piloto_ubicacion.php">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <label for="ubicacion" class="form-label fw-bold">Seleccionar Nueva Ubicación:</label>
                                <select class="form-select form-select-lg" id="ubicacion" name="ubicacion" required>
                                    <option value="Cobán" <?php echo $bus_asignado['ubicacion_actual'] == 'Cobán' ? 'selected' : ''; ?>>Cobán</option>
                                    <option value="En ruta" <?php echo $bus_asignado['ubicacion_actual'] == 'En ruta' ? 'selected' : ''; ?>>En ruta</option>
                                    <option value="San Cristóbal" <?php echo $bus_asignado['ubicacion_actual'] == 'San Cristóbal' ? 'selected' : ''; ?>>San Cristóbal</option>
                                </select>
                            </div>
                            <div class="col-md-6 text-end">
                                <button type="submit" name="actualizar_ubicacion" class="btn btn-primary btn-lg btn-custom">
                                    <i class="bi bi-geo-alt me-2"></i>Actualizar Ubicación
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-custom mt-4">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-lightning me-2"></i>Acciones Rápidas</h6>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="piloto_viajes.php" class="btn btn-outline-primary">
                            <i class="bi bi-journal-check me-1"></i>Ver Mis Viajes
                        </a>
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="bi bi-speedometer2 me-1"></i>Volver al Dashboard
                        </a>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- No Bus Assigned -->
            <div class="card card-custom">
                <div class="card-body text-center py-5">
                    <i class="bi bi-bus-front display-1 text-warning"></i>
                    <h3 class="text-warning mt-3">⚠️ No tienes un bus asignado</h3>
                    <p class="text-muted">Contacta al administrador para que te asigne un bus.</p>
                    <div class="mt-4">
                        <a href="dashboard.php" class="btn btn-primary me-2">
                            <i class="bi bi-arrow-left me-1"></i>Volver al Dashboard
                        </a>
                        <a href="logout.php" class="btn btn-outline-secondary">
                            <i class="bi bi-box-arrow-right me-1"></i>Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Footer Navigation -->
        <div class="d-flex justify-content-between mt-4">
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>Volver al Dashboard
            </a>
            <a href="logout.php" class="btn btn-outline-secondary">
                <i class="bi bi-box-arrow-right me-1"></i>Cerrar Sesión
            </a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>