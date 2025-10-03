<?php
session_start();
include 'conexion.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Obtener datos del usuario
$usuario_actual = $_SESSION['usuario'];
$nombre_actual = $_SESSION['nombre'];
$rol_actual = $_SESSION['rol'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Dashboard</title>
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
        .feature-card {
            height: 100%;
            text-decoration: none;
            color: inherit;
        }
        .feature-card:hover {
            color: inherit;
        }
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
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
        <!-- Welcome Section -->
        <div class="welcome-section p-4 mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-6 fw-bold">Bienvenido, <?php echo $nombre_actual; ?></h1>
                    <p class="lead mb-0">Sistema de Transporte ATPE - Cobán ↔ San Cristóbal</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="bg-light bg-opacity-25 p-3 rounded">
                        <h5 class="mb-1">Rol: <?php echo $rol_actual; ?></h5>
                        <p class="mb-0">Usuario: <?php echo $usuario_actual; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- MENÚ SEGÚN ROL -->
        <?php if ($rol_actual == 'Administrador'): ?>
            <!-- Panel de Administración -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="fw-bold text-primary mb-3">
                        <i class="bi bi-speedometer2 me-2"></i>Panel de Administración
                    </h3>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="admin_usuarios.php" class="card card-custom feature-card">
                        <div class="card-body text-center p-4">
                            <div class="text-primary mb-3">
                                <i class="bi bi-people-fill" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Gestión de Usuarios</h5>
                            <p class="card-text text-muted">Administra pilotos y usuarios del sistema</p>
                            <span class="btn btn-primary">Acceder</span>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-4">
                    <a href="admin_buses.php" class="card card-custom feature-card">
                        <div class="card-body text-center p-4">
                            <div class="text-success mb-3">
                                <i class="bi bi-bus-front" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Gestión de Buses</h5>
                            <p class="card-text text-muted">Administra la flota de buses disponibles</p>
                            <span class="btn btn-success">Acceder</span>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-4">
                    <a href="admin_viajes.php" class="card card-custom feature-card">
                        <div class="card-body text-center p-4">
                            <div class="text-warning mb-3">
                                <i class="bi bi-geo-alt" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Gestión de Viajes</h5>
                            <p class="card-text text-muted">Asigna buses y gestiona viajes</p>
                            <span class="btn btn-warning">Acceder</span>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-4">
                    <a href="ver_reclamos.php" class="card card-custom feature-card">
                        <div class="card-body text-center p-4">
                            <div class="text-info mb-3">
                                <i class="bi bi-chat-dots" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Ver Reclamos</h5>
                            <p class="card-text text-muted">Revisa y gestiona reclamos de usuarios</p>
                            <span class="btn btn-info">Acceder</span>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-4">
                    <a href="reportes.php" class="card card-custom feature-card">
                        <div class="card-body text-center p-4">
                            <div class="text-secondary mb-3">
                                <i class="bi bi-graph-up" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Reportes y Estadísticas</h5>
                            <p class="card-text text-muted">Consulta métricas del sistema</p>
                            <span class="btn btn-secondary">Acceder</span>
                        </div>
                    </a>
                </div>
            </div>
            
        <?php elseif ($rol_actual == 'Piloto'): ?>
            <!-- Panel de Piloto -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="fw-bold text-primary mb-3">
                        <i class="bi bi-steering me-2"></i>Panel de Piloto
                    </h3>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <a href="piloto_ubicacion.php" class="card card-custom feature-card">
                        <div class="card-body text-center p-4">
                            <div class="text-primary mb-3">
                                <i class="bi bi-geo-alt-fill" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Actualizar Ubicación</h5>
                            <p class="card-text text-muted">Actualiza tu ubicación en tiempo real</p>
                            <span class="btn btn-primary">Acceder</span>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-6">
                    <a href="piloto_viajes.php" class="card card-custom feature-card">
                        <div class="card-body text-center p-4">
                            <div class="text-success mb-3">
                                <i class="bi bi-journal-check" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Mis Viajes</h5>
                            <p class="card-text text-muted">Consulta tu historial de viajes</p>
                            <span class="btn btn-success">Acceder</span>
                        </div>
                    </a>
                </div>
            </div>
            
        <?php else: ?>
            <!-- Panel de Usuario -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="fw-bold text-primary mb-3">
                        <i class="bi bi-person me-2"></i>Panel de Usuario
                    </h3>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="usuario_buses.php" class="card card-custom feature-card">
                        <div class="card-body text-center p-4">
                            <div class="text-primary mb-3">
                                <i class="bi bi-bus-front" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Ver Buses Disponibles</h5>
                            <p class="card-text text-muted">Consulta buses en tiempo real</p>
                            <span class="btn btn-primary">Acceder</span>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-4">
                    <a href="usuario_reclamos.php" class="card card-custom feature-card">
                        <div class="card-body text-center p-4">
                            <div class="text-warning mb-3">
                                <i class="bi bi-chat-left-text" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Hacer Reclamo</h5>
                            <p class="card-text text-muted">Reporta incidencias o sugerencias</p>
                            <span class="btn btn-warning">Acceder</span>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-4">
                    <a href="usuario_reclamos_chat.php" class="card card-custom feature-card">
                        <div class="card-body text-center p-4">
                            <div class="text-info mb-3">
                                <i class="bi bi-chat-dots" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Mis Reclamos y Chat</h5>
                            <p class="card-text text-muted">Revisa y responde tus reclamos</p>
                            <span class="btn btn-info">Acceder</span>
                        </div>
                    </a>
                </div>
                
                <!-- Solo esta tarjeta centrada -->
                <div class="col-md-12">  <!-- Cambiado de col-md-6 a col-md-12 -->
                    <div class="d-flex justify-content-center">  <!-- Contenedor centrado -->
                        <a href="servicio_cliente.php" class="card card-custom feature-card" style="max-width: 400px;">  <!-- Ancho máximo -->
                            <div class="card-body text-center p-4">
                                <div class="text-success mb-3">
                                    <i class="bi bi-headset" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="card-title fw-bold">Servicio al Cliente</h5>
                                <p class="card-text text-muted">Información de contacto y horarios</p>
                                <span class="btn btn-success">Acceder</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Footer Section -->
        <div class="text-center mt-5 pt-4 border-top">
            <p class="text-muted">
                <i class="bi bi-bus-front me-1"></i>ATPE - Sistema de Transporte Extraurbano
                <br>
                <small>Cobán ↔ San Cristóbal</small>
            </p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>