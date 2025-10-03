<?php
session_start();
include 'conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador') {
    header("Location: login.php");
    exit();
}

// Procesar acciones: agregar, editar, eliminar
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['agregar_usuario'])) {
        // Agregar nuevo usuario (piloto o ayudante)
        $nombre = trim($_POST['nombre']);
        $usuario = trim($_POST['usuario']);
        $contrasena = $_POST['contrasena'];
        $rol = $_POST['rol'];
        
        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre_completo, usuario, contrasena, id_rol, creado_por) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssii", $nombre, $usuario, $contrasena_hash, $rol, $_SESSION['id_usuario']);
        $stmt->execute();
        
    } elseif (isset($_POST['cambiar_estado'])) {
        // Activar/Desactivar usuario
        $id_usuario = $_POST['id_usuario'];
        $nuevo_estado = $_POST['nuevo_estado'];
        
        // Prevenir que admin se desactive a sí mismo
        if ($id_usuario != $_SESSION['id_usuario']) {
            $sql = "UPDATE usuarios SET estado = ? WHERE id_usuario = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("si", $nuevo_estado, $id_usuario);
            $stmt->execute();
        }
    }
}

// Obtener lista de usuarios (excepto el admin actual)
$sql_usuarios = "SELECT u.*, r.nombre_rol 
                 FROM usuarios u 
                 INNER JOIN roles r ON u.id_rol = r.id_rol 
                 WHERE u.id_usuario != ? 
                 ORDER BY u.estado DESC, u.fecha_creacion DESC";
$stmt = $conexion->prepare($sql_usuarios);
$stmt->bind_param("i", $_SESSION['id_usuario']);
$stmt->execute();
$usuarios = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Gestión de Usuarios</title>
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

        /* Estados */
        .status-active { background-color: #d4edda; color: #155724; }
        .status-inactivo { background-color: #f8d7da; color: #721c24; }

        /* Roles */
        .role-admin { background-color: #6f42c1; color: white; }
        .role-piloto { background-color: #fd7e14; color: white; }
        .role-usuario { background-color: #20c997; color: white; }

        .btn-action { margin: 2px; }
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
                    <i class="bi bi-people-fill me-2"></i>Gestión de Usuarios
                </h1>
                <p class="text-muted">Administra los usuarios del sistema ATPE</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-left me-1"></i>Dashboard
                </a>
                <a href="admin_buses.php" class="btn btn-primary">
                    <i class="bi bi-bus-front me-1"></i>Gestión de Buses
                </a>
            </div>
        </div>

        <!-- Add User Form -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-plus me-2"></i>Agregar Nuevo Usuario
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="admin_usuarios.php" class="row g-3">
                    <div class="col-md-3">
                        <label for="nombre" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               placeholder="Ej: Juan Pérez" required>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="usuario" class="form-label">Usuario</label>
                        <input type="text" class="form-control" id="usuario" name="usuario" 
                               placeholder="Ej: juan.perez" required>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena" 
                               placeholder="Mínimo 6 caracteres" required minlength="6">
                    </div>
                    
                    <div class="col-md-2">
                        <label for="rol" class="form-label">Rol</label>
                        <select class="form-select" id="rol" name="rol" required>
                            <option value="">Seleccionar rol</option>
                            <option value="2">Piloto</option>
                            <option value="3">Usuario Normal</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" name="agregar_usuario" class="btn btn-primary">
                            <i class="bi bi-person-plus me-1"></i>Agregar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Users List -->
        <div class="card card-custom">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul me-2"></i>Usuarios Registrados
                    <span class="badge bg-light text-dark ms-2"><?php echo $usuarios->num_rows; ?></span>
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Usuario</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Fecha Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($usuario = $usuarios->fetch_assoc()): 
                                $status_class = $usuario['estado'] == 'Activo' ? 'status-active' : 'status-inactivo';
                                $role_class = '';
                                switch($usuario['nombre_rol']) {
                                    case 'Administrador': $role_class = 'role-admin'; break;
                                    case 'Piloto': $role_class = 'role-piloto'; break;
                                    case 'Usuario': $role_class = 'role-usuario'; break;
                                }
                            ?>
                            <tr>
                                <td class="fw-bold">#<?php echo $usuario['id_usuario']; ?></td>
                                <td>
                                    <i class="bi bi-person-circle me-1"></i>
                                    <?php echo $usuario['nombre_completo']; ?>
                                </td>
                                <td>
                                    <code><?php echo $usuario['usuario']; ?></code>
                                </td>
                                <td>
                                    <span class="badge rounded-pill <?php echo $role_class; ?>">
                                        <?php echo $usuario['nombre_rol']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill <?php echo $status_class; ?>">
                                        <?php echo $usuario['estado']; ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?php echo date('d/m/Y', strtotime($usuario['fecha_creacion'])); ?></small>
                                </td>
                                <td>
                                    <form method="POST" action="admin_usuarios.php" class="d-inline">
                                        <input type="hidden" name="id_usuario" value="<?php echo $usuario['id_usuario']; ?>">
                                        <?php if ($usuario['estado'] == 'Activo'): ?>
                                            <input type="hidden" name="nuevo_estado" value="Inactivo">
                                            <button type="submit" name="cambiar_estado" 
                                                    class="btn btn-warning btn-sm btn-action"
                                                    title="Desactivar usuario">
                                                <i class="bi bi-pause-circle"></i>
                                            </button>
                                        <?php else: ?>
                                            <input type="hidden" name="nuevo_estado" value="Activo">
                                            <button type="submit" name="cambiar_estado" 
                                                    class="btn btn-success btn-sm btn-action"
                                                    title="Activar usuario">
                                                <i class="bi bi-play-circle"></i>
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if ($usuarios->num_rows == 0): ?>
                <div class="text-center py-4">
                    <i class="bi bi-people display-1 text-muted"></i>
                    <h5 class="text-muted mt-3">No hay usuarios registrados</h5>
                    <p class="text-muted">Agrega el primer usuario usando el formulario superior</p>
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