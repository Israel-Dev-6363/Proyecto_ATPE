<?php
session_start();
include 'conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador') {
    header("Location: login.php");
    exit();
}

// Procesar asignación de bus a piloto
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['asignar_bus'])) {
        $id_bus = $_POST['id_bus'];
        $id_piloto = $_POST['id_piloto'];
        
        // Verificar si el bus ya está asignado
        $sql_check = "SELECT * FROM asignaciones WHERE id_bus = ? AND estado = 'Activa'";
        $stmt_check = $conexion->prepare($sql_check);
        $stmt_check->bind_param("i", $id_bus);
        $stmt_check->execute();
        
        if ($stmt_check->get_result()->num_rows > 0) {
            $error = "Este bus ya está asignado a otro piloto";
        } else {
            // Asignar bus al piloto
            $sql = "INSERT INTO asignaciones (id_bus, id_piloto) VALUES (?, ?)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ii", $id_bus, $id_piloto);
            
            if ($stmt->execute()) {
                $exito = "Bus asignado correctamente al piloto";
            } else {
                $error = "Error al asignar el bus";
            }
        }
        
    } elseif (isset($_POST['finalizar_asignacion'])) {
        // Finalizar asignación
        $id_asignacion = $_POST['id_asignacion'];
        
        $sql = "UPDATE asignaciones SET estado = 'Finalizada' WHERE id_asignacion = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_asignacion);
        $stmt->execute();
        
        $exito = "Asignación finalizada correctamente";
    }
}

// Obtener pilotos activos
$sql_pilotos = "SELECT * FROM usuarios WHERE id_rol = 2 AND estado = 'Activo'";
$pilotos = $conexion->query($sql_pilotos);

// Obtener buses disponibles (no asignados)
$sql_buses_disponibles = "SELECT b.* FROM buses b 
                         LEFT JOIN asignaciones a ON b.id_bus = a.id_bus AND a.estado = 'Activa' 
                         WHERE a.id_asignacion IS NULL AND b.estado = 'Activo'";
$buses_disponibles = $conexion->query($sql_buses_disponibles);

// Obtener asignaciones activas
$sql_asignaciones = "SELECT a.*, b.numero_bus, b.placa, u.nombre_completo 
                    FROM asignaciones a 
                    JOIN buses b ON a.id_bus = b.id_bus 
                    JOIN usuarios u ON a.id_piloto = u.id_usuario 
                    WHERE a.estado = 'Activa' 
                    ORDER BY a.fecha_asignacion DESC";
$asignaciones = $conexion->query($sql_asignaciones);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Gestión de Viajes</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-yellow: #F4C542;
            --secondary-blue: #3BB3F9;
            --dark-blue: #2B2655;
            --light-gray: #E5E5E5;
            --dark-gray: #2D2D2D;
        }

        /* Navbar */
        .navbar-custom {
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--secondary-blue) 100%);
        }

        /* Cards */
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }
        .card-custom:hover {
            transform: translateY(-2px);
        }

        .assignment-card {
            border-left: 6px solid var(--primary-yellow);
            background-color: #fffef7;
        }

        /* Card Headers */
        .card-header.bg-primary {
            background-color: var(--primary-yellow) !important;
            color: var(--dark-blue) !important;
            font-weight: bold;
        }

        /* Botones */
        .btn-primary {
            background-color: var(--primary-yellow) !important;
            border-color: var(--primary-yellow) !important;
            color: var(--dark-blue) !important;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #e1b731 !important;
            border-color: #e1b731 !important;
        }

        .btn-outline-primary {
            border-color: var(--primary-yellow) !important;
            color: var(--primary-yellow) !important;
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-yellow) !important;
            color: var(--dark-blue) !important;
        }

        .btn-info {
            background-color: var(--secondary-blue) !important;
            border-color: var(--secondary-blue) !important;
            color: white !important;
        }

        .btn-outline-danger {
            border-color: #dc3545 !important;
            color: #dc3545 !important;
        }
        .btn-outline-danger:hover {
            background-color: #dc3545 !important;
            color: white !important;
        }

        /* Badges */
        .badge.bg-success {
            background-color: var(--secondary-blue) !important;
            color: white !important;
        }
        .badge.bg-light {
            background-color: var(--light-gray) !important;
            color: var(--dark-gray) !important;
        }

        /* Textos */
        .text-primary {
            color: var(--secondary-blue) !important;
        }
        .text-success {
            color: var(--primary-yellow) !important;
        }
        .text-muted {
            color: var(--dark-gray) !important;
        }

        /* Alerts */
        .alert-success {
            background-color: #dff6dd !important;
            border-color: #badbcc !important;
            color: #1e4620 !important;
        }
        .alert-danger {
            background-color: #f8d7da !important;
            border-color: #f5c2c7 !important;
            color: #842029 !important;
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
                <h1 class="h3 fw-bold text-success">
                    <i class="bi bi-geo-alt me-2"></i>Gestión de Viajes y Asignaciones
                </h1>
                <p class="text-muted">Asigna buses a pilotos y gestiona las asignaciones activas</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-left me-1"></i>Dashboard
                </a>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($exito)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?php echo $exito; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Assign Bus Form -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-primary">
                <h5 class="mb-0">
                    <i class="bi bi-link me-2"></i>Asignar Bus a Piloto
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="admin_viajes.php" class="row g-3">
                    <div class="col-md-6">
                        <label for="id_piloto" class="form-label">Seleccionar Piloto</label>
                        <select class="form-select" id="id_piloto" name="id_piloto" required>
                            <option value="">-- Seleccionar Piloto --</option>
                            <?php while($piloto = $pilotos->fetch_assoc()): ?>
                                <option value="<?php echo $piloto['id_usuario']; ?>">
                                    <?php echo $piloto['nombre_completo']; ?> (<?php echo $piloto['usuario']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="id_bus" class="form-label">Seleccionar Bus Disponible</label>
                        <select class="form-select" id="id_bus" name="id_bus" required>
                            <option value="">-- Seleccionar Bus --</option>
                            <?php while($bus = $buses_disponibles->fetch_assoc()): ?>
                                <option value="<?php echo $bus['id_bus']; ?>">
                                    <?php echo $bus['numero_bus']; ?> - <?php echo $bus['placa']; ?> (<?php echo $bus['ubicacion_actual']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="col-12">
                        <button type="submit" name="asignar_bus" class="btn btn-primary">
                            <i class="bi bi-link me-1"></i>Asignar Bus
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Active Assignments -->
        <div class="card card-custom">
            <div class="card-header bg-primary">
                <h5 class="mb-0">
                    <i class="bi bi-list-check me-2"></i>Asignaciones Activas
                    <span class="badge bg-light text-dark ms-2"><?php echo $asignaciones->num_rows; ?></span>
                </h5>
            </div>
            <div class="card-body">
                <?php if ($asignaciones->num_rows > 0): ?>
                    <div class="row">
                        <?php while($asignacion = $asignaciones->fetch_assoc()): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card assignment-card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title fw-bold text-success">
                                            <i class="bi bi-person-badge me-1"></i><?php echo $asignacion['nombre_completo']; ?>
                                        </h6>
                                        <span class="badge bg-success">Activa</span>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <i class="bi bi-bus-front text-primary me-2"></i>
                                        <strong><?php echo $asignacion['numero_bus']; ?></strong>
                                        <small class="text-muted">(Placa: <?php echo $asignacion['placa']; ?>)</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <i class="bi bi-calendar-event text-secondary me-2"></i>
                                        <small class="text-muted">
                                            Asignado: <?php echo date('d/m/Y H:i', strtotime($asignacion['fecha_asignacion'])); ?>
                                        </small>
                                    </div>
                                    
                                    <form method="POST" action="admin_viajes.php" class="mt-2">
                                        <input type="hidden" name="id_asignacion" value="<?php echo $asignacion['id_asignacion']; ?>">
                                        <button type="submit" name="finalizar_asignacion" 
                                                onclick="return confirm('¿Finalizar esta asignación?')"
                                                class="btn btn-outline-danger btn-sm w-100">
                                            <i class="bi bi-x-circle me-1"></i>Finalizar Asignación
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <h5 class="text-muted mt-3">No hay asignaciones activas</h5>
                        <p class="text-muted">Asigna un bus a un piloto usando el formulario superior</p>
                    </div>
                <?php endif; ?>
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
                <a href="admin_buses.php" class="btn btn-primary me-2">
                    <i class="bi bi-bus-front me-1"></i>Gestión de Buses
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
