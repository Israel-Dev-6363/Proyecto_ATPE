<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Servicio al Cliente</title>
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
        .info-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border-radius: 10px;
        }
        .schedule-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border-radius: 10px;
        }
        .route-card {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            border-radius: 10px;
        }
        .contact-item {
            padding: 15px;
            margin: 5px 0;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        .schedule-item {
            padding: 10px;
            margin: 5px 0;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        .route-item {
            padding: 10px;
            margin: 5px 0;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        .btn-custom {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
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
                        <i class="bi bi-headset me-3"></i>Servicio al Cliente
                    </h1>
                    <p class="lead mb-0">Estamos aquí para ayudarte</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="bg-light bg-opacity-25 p-3 rounded">
                        <h5 class="mb-1">Usuario Activo</h5>
                        <p class="mb-0"><?php echo $_SESSION['nombre']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Information Cards -->
        <div class="row g-4 mb-4">
            <!-- Información de Contacto -->
            <div class="col-lg-4">
                <div class="info-card p-4 h-100">
                    <h3 class="fw-bold mb-4">
                        <i class="bi bi-telephone-fill me-2"></i>Información de Contacto
                    </h3>
                    
                    <div class="contact-item">
                        <h5 class="fw-bold mb-2">
                            <i class="bi bi-building me-2"></i>Central de Transporte ATPE
                        </h5>
                    </div>
                    
                    <div class="contact-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-telephone me-2"></i>Teléfono
                        </h6>
                        <p class="mb-0">+502 4560-4086</p>
                    </div>
                    
                    <div class="contact-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-envelope me-2"></i>Email
                        </h6>
                        <p class="mb-0">servicio@atpe.com</p>
                    </div>
                    
                    <div class="contact-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-geo-alt me-2"></i>Dirección
                        </h6>
                        <p class="mb-0">Cobán, Alta Verapaz</p>
                    </div>
                </div>
            </div>

            <!-- Horarios de Atención -->
            <div class="col-lg-4">
                <div class="schedule-card p-4 h-100">
                    <h3 class="fw-bold mb-4">
                        <i class="bi bi-clock-fill me-2"></i>Horarios de Atención
                    </h3>
                    
                    <div class="schedule-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-calendar-week me-2"></i>Lunes a Viernes
                        </h6>
                        <p class="mb-0">6:00 AM - 8:00 PM</p>
                    </div>
                    
                    <div class="schedule-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-calendar-event me-2"></i>Sábados y Domingos
                        </h6>
                        <p class="mb-0">7:00 AM - 6:00 PM</p>
                    </div>
                    
                    <div class="schedule-item mt-4">
                        <div class="text-center">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Atención continua todos los días</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información de Ruta -->
            <div class="col-lg-4">
                <div class="route-card p-4 h-100">
                    <h3 class="fw-bold mb-4">
                        <i class="bi bi-signpost-fill me-2"></i>Ruta Cobán - San Cristóbal
                    </h3>
                    
                    <div class="route-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-clock me-2"></i>Salidas
                        </h6>
                        <p class="mb-0">Cada 30 minutos</p>
                    </div>
                    
                    <div class="route-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-currency-dollar me-2"></i>Tarifa
                        </h6>
                        <p class="mb-0">Q10.00 por persona</p>
                    </div>
                    
                    <div class="route-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-people me-2"></i>Capacidad
                        </h6>
                        <p class="mb-0">25 pasajeros por bus</p>
                    </div>
                    
                    <div class="route-item mt-3">
                        <div class="text-center">
                            <i class="bi bi-arrow-left-right me-2"></i>
                            <strong>Servicio bidireccional</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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

        <!-- Additional Information -->
        <div class="card card-custom mb-4">
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="fw-bold text-primary mb-3">
                            <i class="bi bi-shield-check me-2"></i>Compromiso de Servicio
                        </h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Puntualidad en horarios</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Buses en excelente estado</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Personal capacitado</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Atención personalizada</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold text-primary mb-3">
                            <i class="bi bi-question-circle me-2"></i>¿Necesitas Ayuda?
                        </h5>
                        <p class="text-muted">
                            Nuestro equipo de servicio al cliente está disponible para resolver 
                            cualquier duda, reclamo o sugerencia que tengas sobre nuestros servicios.
                        </p>
                        <p class="text-muted mb-0">
                            <strong>¡Tu comodidad y seguridad son nuestra prioridad!</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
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