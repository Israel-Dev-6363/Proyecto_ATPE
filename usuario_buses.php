<?php
session_start();
include 'conexion.php';

// Verificar si está logueado (cualquier rol puede ver esta página)
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Filtrar buses por ubicación si se solicita
$filtro_ubicacion = isset($_GET['ubicacion']) ? $_GET['ubicacion'] : '';

if ($filtro_ubicacion) {
    $sql_buses = "SELECT * FROM buses WHERE ubicacion_actual = ? AND estado = 'Activo' ORDER BY numero_bus";
    $stmt = $conexion->prepare($sql_buses);
    $stmt->bind_param("s", $filtro_ubicacion);
    $stmt->execute();
    $buses = $stmt->get_result();
} else {
    $sql_buses = "SELECT * FROM buses WHERE estado = 'Activo' ORDER BY ubicacion_actual, numero_bus";
    $buses = $conexion->query($sql_buses);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Buses Disponibles</title>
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
            transition: transform 0.3s;
        }
        .card-custom:hover {
            transform: translateY(-2px);
        }
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
        }
        .filter-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border-radius: 10px;
        }
        .table-container {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .table-custom {
            margin-bottom: 0;
        }
        .table-custom th {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            font-weight: 600;
        }
        .table-custom td {
            vertical-align: middle;
            border-color: #e9ecef;
        }
        .btn-custom {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .location-badge {
            font-size: 0.9rem;
            padding: 8px 15px;
            border-radius: 20px;
        }
        .location-coban {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }
        .location-ruta {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
        }
        .location-cristobal {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #333;
        }
        .status-active {
            color: #28a745;
            font-weight: 600;
        }
        .no-buses-card {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 10px;
            padding: 30px;
            text-align: center;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="bi bi-bus-front me-2"></i>ATPE
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle me-1"></i><?php echo $_SESSION['nombre']; ?>
                    <span class="badge bg-light text-dark ms-1"><?php echo $_SESSION['rol']; ?></span>
                </span>
                <a class="nav-link" href="logout.php">
                    <i class="bi bi-box-arrow-right me-1"></i>Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Header Section -->
        <div class="header-section p-4 mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-6 fw-bold">
                        <i class="bi bi-bus-front me-3"></i>Buses Disponibles
                    </h1>
                    <p class="lead mb-0">Consulta el estado de nuestra flota en tiempo real</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="bg-light bg-opacity-25 p-3 rounded">
                        <h5 class="mb-1">Usuario Activo</h5>
                        <p class="mb-0"><?php echo $_SESSION['nombre']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-card p-4 mb-4">
            <h3 class="fw-bold mb-3">
                <i class="bi bi-funnel me-2"></i>Filtrar por Ubicación
            </h3>
            <form method="GET" action="usuario_buses.php">
                <div class="row align-items-end">
                    <div class="col-md-6">
                        <label for="ubicacion" class="form-label fw-semibold">Seleccionar ubicación:</label>
                        <select name="ubicacion" id="ubicacion" class="form-select form-select-lg" onchange="this.form.submit()">
                            <option value="">Todas las ubicaciones</option>
                            <option value="Cobán" <?php echo $filtro_ubicacion == 'Cobán' ? 'selected' : ''; ?>>
                                📍 Cobán
                            </option>
                            <option value="En ruta" <?php echo $filtro_ubicacion == 'En ruta' ? 'selected' : ''; ?>>
                                🚌 En ruta
                            </option>
                            <option value="San Cristóbal" <?php echo $filtro_ubicacion == 'San Cristóbal' ? 'selected' : ''; ?>>
                                📍 San Cristóbal
                            </option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <?php if ($filtro_ubicacion): ?>
                            <div class="text-end">
                                <span class="location-badge 
                                    <?php 
                                        echo $filtro_ubicacion == 'Cobán' ? 'location-coban' : 
                                            ($filtro_ubicacion == 'En ruta' ? 'location-ruta' : 'location-cristobal'); 
                                    ?>">
                                    Mostrando: <?php echo $filtro_ubicacion; ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- Buses Table Section -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                <h4 class="card-title mb-0">
                    <i class="bi bi-list-ul me-2"></i>Buses Activos
                </h4>
            </div>
            <div class="card-body p-0">
                <?php if ($buses->num_rows > 0): ?>
                    <div class="table-container">
                        <table class="table table-custom table-hover">
                            <thead>
                                <tr>
                                    <th>
                                        <i class="bi bi-hash me-1"></i>Número Bus
                                    </th>
                                    <th>
                                        <i class="bi bi-credit-card me-1"></i>Placa
                                    </th>
                                    <th>
                                        <i class="bi bi-geo-alt me-1"></i>Ubicación Actual
                                    </th>
                                    <th>
                                        <i class="bi bi-check-circle me-1"></i>Estado
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($bus = $buses->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold text-primary fs-5">
                                            <i class="bi bi-bus-front-fill me-2"></i>
                                            <?php echo $bus['numero_bus']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <code class="bg-light p-2 rounded"><?php echo $bus['placa']; ?></code>
                                    </td>
                                    <td>
                                        <span class="location-badge 
                                            <?php 
                                                echo $bus['ubicacion_actual'] == 'Cobán' ? 'location-coban' : 
                                                    ($bus['ubicacion_actual'] == 'En ruta' ? 'location-ruta' : 'location-cristobal'); 
                                            ?>">
                                            <?php 
                                                $icono = $bus['ubicacion_actual'] == 'En ruta' ? '🚌' : '📍';
                                                echo $icono . ' ' . $bus['ubicacion_actual']; 
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-active">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            <?php echo $bus['estado']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="no-buses-card">
                        <div class="mb-3">
                            <i class="bi bi-bus-front" style="font-size: 4rem; color: #ff6b35;"></i>
                        </div>
                        <h4 class="fw-bold text-dark">No hay buses disponibles</h4>
                        <p class="text-muted mb-0">
                            <?php if ($filtro_ubicacion): ?>
                                No se encontraron buses activos en <strong><?php echo $filtro_ubicacion; ?></strong>.
                                <br>Prueba seleccionar "Todas las ubicaciones" para ver todos los buses disponibles.
                            <?php else: ?>
                                No hay buses activos en este momento. Por favor, intenta más tarde.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Summary Card -->
        <?php if ($buses->num_rows > 0): ?>
        <div class="card card-custom mb-4">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="bi bi-bus-front text-primary" style="font-size: 2rem;"></i>
                            <h4 class="fw-bold text-primary mt-2"><?php echo $buses->num_rows; ?></h4>
                            <p class="text-muted mb-0">
                                <?php echo $filtro_ubicacion ? 'Buses en ' . $filtro_ubicacion : 'Total de Buses Activos'; ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="bi bi-clock text-success" style="font-size: 2rem;"></i>
                            <h4 class="fw-bold text-success mt-2">24/7</h4>
                            <p class="text-muted mb-0">Monitoreo en Tiempo Real</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="bi bi-arrow-repeat text-info" style="font-size: 2rem;"></i>
                            <h4 class="fw-bold text-info mt-2">30min</h4>
                            <p class="text-muted mb-0">Frecuencia de Salidas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Navigation Buttons -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <a href="dashboard.php" class="btn btn-primary btn-custom w-100">
                    <i class="bi bi-arrow-left me-2"></i>Volver al Dashboard
                </a>
            </div>
            <div class="col-md-4">
                <a href="usuario_reclamos.php" class="btn btn-warning btn-custom w-100">
                    <i class="bi bi-chat-left-text me-2"></i>Hacer Reclamo
                </a>
            </div>
            <div class="col-md-4">
                <a href="logout.php" class="btn btn-danger btn-custom w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-5 pt-4 border-top">
            <p class="text-muted">
                <i class="bi bi-bus-front me-1"></i>ATPE - Sistema de Transporte Extraurbano
                <br>
                <small>Información actualizada en tiempo real</small>
            </p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>