<?php
session_start();
include 'conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador') {
    header("Location: login.php");
    exit();
}

// Variable para modo edición
$modo_edicion = false;
$bus_editar = null;

// Procesar acciones: agregar, editar, eliminar buses
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['agregar_bus'])) {
        // Agregar nuevo bus
        $numero_bus = trim($_POST['numero_bus']);
        $placa = trim($_POST['placa']);
        $estado = $_POST['estado'];
        $ubicacion = $_POST['ubicacion'];
        
        $sql = "INSERT INTO buses (numero_bus, placa, estado, ubicacion_actual) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $numero_bus, $placa, $estado, $ubicacion);
        $stmt->execute();
        
    } elseif (isset($_POST['editar_bus'])) {
        // Editar bus existente
        $id_bus = $_POST['id_bus'];
        $numero_bus = trim($_POST['numero_bus']);
        $placa = trim($_POST['placa']);
        $estado = $_POST['estado'];
        $ubicacion = $_POST['ubicacion'];
        
        $sql = "UPDATE buses SET numero_bus = ?, placa = ?, estado = ?, ubicacion_actual = ? WHERE id_bus = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssssi", $numero_bus, $placa, $estado, $ubicacion, $id_bus);
        $stmt->execute();
        
    } elseif (isset($_POST['eliminar_bus'])) {
        // Eliminar bus
        $id_bus = $_POST['id_bus'];
        $sql = "DELETE FROM buses WHERE id_bus = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_bus);
        $stmt->execute();
        
    } elseif (isset($_POST['modo_edicion'])) {
        // Activar modo edición
        $modo_edicion = true;
        $id_bus = $_POST['id_bus'];
        $sql_bus = "SELECT * FROM buses WHERE id_bus = ?";
        $stmt = $conexion->prepare($sql_bus);
        $stmt->bind_param("i", $id_bus);
        $stmt->execute();
        $bus_editar = $stmt->get_result()->fetch_assoc();
    }
}

// Obtener lista de buses
$sql_buses = "SELECT * FROM buses ORDER BY estado, numero_bus";
$buses = $conexion->query($sql_buses);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Gestión de Buses</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap personalizado con tu paleta -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #F4C542;
            --bs-secondary: #2B2655;
            --bs-info: #3BB3F9;
            --bs-light: #E5E5E5;
            --bs-dark: #2B2655;
        }
        
        .btn-primary {
            --bs-btn-bg: var(--bs-primary);
            --bs-btn-border-color: var(--bs-primary);
            --bs-btn-hover-bg: #e6b63a;
            --bs-btn-hover-border-color: #e6b63a;
            --bs-btn-active-bg: #d8a82e;
            --bs-btn-active-border-color: #d8a82e;
            --bs-btn-disabled-bg: var(--bs-primary);
            --bs-btn-disabled-border-color: var(--bs-primary);
            color: #2B2655;
            font-weight: 600;
        }
        
        .btn-outline-primary {
            --bs-btn-color: var(--bs-primary);
            --bs-btn-border-color: var(--bs-primary);
            --bs-btn-hover-bg: var(--bs-primary);
            --bs-btn-hover-border-color: var(--bs-primary);
            --bs-btn-hover-color: #2B2655;
            --bs-btn-active-bg: var(--bs-primary);
            --bs-btn-active-border-color: var(--bs-primary);
            --bs-btn-disabled-color: var(--bs-primary);
            --bs-btn-disabled-border-color: var(--bs-primary);
        }
        
        .btn-info {
            --bs-btn-bg: var(--bs-info);
            --bs-btn-border-color: var(--bs-info);
            --bs-btn-hover-bg: #2aa3f0;
            --bs-btn-hover-border-color: #2aa3f0;
            --bs-btn-active-bg: #1a93e0;
            --bs-btn-active-border-color: #1a93e0;
            color: #2B2655;
            font-weight: 600;
        }
        
        .bg-primary {
            background-color: var(--bs-primary) !important;
            color: #2B2655 !important;
        }
        
        .text-primary {
            color: #2B2655 !important;
        }
        
        .bg-secondary {
            background-color: var(--bs-secondary) !important;
        }
        
        .bg-info {
            background-color: var(--bs-info) !important;
            color: #2B2655 !important;
        }
        
        .table-dark {
            --bs-table-bg: var(--bs-secondary);
            --bs-table-striped-bg: #3a3466;
            --bs-table-striped-color: #fff;
            --bs-table-active-bg: #4a4488;
            --bs-table-active-color: #fff;
            --bs-table-hover-bg: #3a3466;
            --bs-table-hover-color: #fff;
            color: #fff;
            border-color: #3a3466;
        }
        
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            --bs-table-accent-bg: var(--bs-light);
            color: var(--bs-dark);
        }
        
        .badge.bg-primary {
            background-color: var(--bs-primary) !important;
            color: #2B2655 !important;
        }
        
        .badge.bg-secondary {
            background-color: var(--bs-secondary) !important;
            color: white !important;
        }
        
        .badge.bg-info {
            background-color: var(--bs-info) !important;
            color: #2B2655 !important;
        }
        
        .navbar-custom {
            background-color: var(--bs-secondary) !important;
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
        
        .status-active { 
            background-color: #d4edda !important; 
            color: #155724 !important; 
        }
        .status-descanso { 
            background-color: #fff3cd !important; 
            color: #856404 !important; 
        }
        .status-inactivo { 
            background-color: #f8d7da !important; 
            color: #721c24 !important; 
        }
        
        .btn-action { 
            margin: 2px; 
        }
    </style>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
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
                    <i class="bi bi-bus-front me-2"></i>Gestión de Buses
                </h1>
                <p class="text-muted">Administra la flota de buses del sistema ATPE</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-left me-1"></i>Dashboard
                </a>
                <a href="admin_usuarios.php" class="btn btn-primary">
                    <i class="bi bi-people me-1"></i>Gestión de Usuarios
                </a>
            </div>
        </div>

        <!-- Add/Edit Bus Form -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-primary text-dark">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-<?php echo $modo_edicion ? 'pencil' : 'plus-circle'; ?> me-2"></i>
                    <?php echo $modo_edicion ? 'Editar Bus' : 'Agregar Nuevo Bus'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="admin_buses.php" class="row g-3">
                    <?php if ($modo_edicion): ?>
                        <input type="hidden" name="id_bus" value="<?php echo $bus_editar['id_bus']; ?>">
                    <?php endif; ?>
                    
                    <div class="col-md-3">
                        <label for="numero_bus" class="form-label">Número de Bus</label>
                        <input type="text" class="form-control" id="numero_bus" name="numero_bus" 
                               placeholder="Ej: M-01" 
                               value="<?php echo $modo_edicion ? $bus_editar['numero_bus'] : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="placa" class="form-label">Placa</label>
                        <input type="text" class="form-control" id="placa" name="placa" 
                               placeholder="Ej: 123-ABC" 
                               value="<?php echo $modo_edicion ? $bus_editar['placa'] : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select" id="estado" name="estado" required>
                            <option value="Activo" <?php echo ($modo_edicion && $bus_editar['estado'] == 'Activo') ? 'selected' : ''; ?>>Activo</option>
                            <option value="Descanso" <?php echo ($modo_edicion && $bus_editar['estado'] == 'Descanso') ? 'selected' : ''; ?>>Descanso</option>
                            <option value="Inactivo" <?php echo ($modo_edicion && $bus_editar['estado'] == 'Inactivo') ? 'selected' : ''; ?>>Inactivo</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="ubicacion" class="form-label">Ubicación</label>
                        <select class="form-select" id="ubicacion" name="ubicacion" required>
                            <option value="Cobán" <?php echo ($modo_edicion && $bus_editar['ubicacion_actual'] == 'Cobán') ? 'selected' : ''; ?>>Cobán</option>
                            <option value="En ruta" <?php echo ($modo_edicion && $bus_editar['ubicacion_actual'] == 'En ruta') ? 'selected' : ''; ?>>En ruta</option>
                            <option value="San Cristóbal" <?php echo ($modo_edicion && $bus_editar['ubicacion_actual'] == 'San Cristóbal') ? 'selected' : ''; ?>>San Cristóbal</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2 d-flex align-items-end">
                        <?php if ($modo_edicion): ?>
                            <button type="submit" name="editar_bus" class="btn btn-success me-2">
                                <i class="bi bi-check-circle me-1"></i>Guardar
                            </button>
                            <a href="admin_buses.php" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i>Cancelar
                            </a>
                        <?php else: ?>
                            <button type="submit" name="agregar_bus" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>Agregar Bus
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Buses List -->
        <div class="card card-custom">
            <div class="card-header bg-primary text-dark">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-list-ul me-2"></i>Buses Registrados
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Número Bus</th>
                                <th>Placa</th>
                                <th>Estado</th>
                                <th>Ubicación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($bus = $buses->fetch_assoc()): 
                                $status_class = '';
                                switch($bus['estado']) {
                                    case 'Activo': $status_class = 'status-active'; break;
                                    case 'Descanso': $status_class = 'status-descanso'; break;
                                    case 'Inactivo': $status_class = 'status-inactivo'; break;
                                }
                            ?>
                            <tr>
                                <td class="fw-bold">#<?php echo $bus['id_bus']; ?></td>
                                <td>
                                    <span class="badge bg-primary fs-6"><?php echo $bus['numero_bus']; ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo $bus['placa']; ?></span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill <?php echo $status_class; ?>">
                                        <?php echo $bus['estado']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo $bus['ubicacion_actual']; ?></span>
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <form method="POST" action="admin_buses.php" class="me-2">
                                            <input type="hidden" name="id_bus" value="<?php echo $bus['id_bus']; ?>">
                                            <button type="submit" name="modo_edicion" class="btn btn-warning btn-sm btn-action">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="admin_buses.php">
                                            <input type="hidden" name="id_bus" value="<?php echo $bus['id_bus']; ?>">
                                            <button type="submit" name="eliminar_bus" 
                                                    onclick="return confirm('¿Estás seguro de eliminar este bus?')"
                                                    class="btn btn-danger btn-sm btn-action">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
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