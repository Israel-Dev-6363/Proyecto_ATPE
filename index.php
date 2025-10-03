<?php
session_start();
// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Sistema de Transporte</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 2rem;
        }
        .feature-card {
            transition: transform 0.3s;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .bus-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .btn-custom {
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            margin: 0.5rem;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <div class="bus-icon">🚍</div>
                    <h1 class="display-4 fw-bold mb-3">ATPE - Administración de Transporte Público Extraurbano</h1>
                    <p class="lead mb-4">Sistema de Gestión de Transporte Cobán - San Cristóbal</p>
                    <div class="d-flex flex-wrap justify-content-center">
                        <a href="login.php" class="btn btn-light btn-lg btn-custom">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                        </a>
                        <a href="registro.php" class="btn btn-outline-light btn-lg btn-custom">
                            <i class="bi bi-person-plus me-2"></i>Registrarse
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <!-- Features Section -->
        <div class="row mb-5">
            <div class="col-12 text-center mb-4">
                <h2 class="fw-bold">¿Qué puedes hacer en nuestro sistema?</h2>
                <p class="text-muted">Plataforma integral para la gestión del transporte extraurbano</p>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card feature-card shadow-sm border-0">
                    <div class="card-body text-center p-4">
                        <div class="text-primary mb-3">
                            <i class="bi bi-people-fill" style="font-size: 2.5rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold">Usuarios/Pasajeros</h5>
                        <p class="card-text">
                            Ver buses disponibles, hacer reclamos, contactar con servicio al cliente
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card feature-card shadow-sm border-0">
                    <div class="card-body text-center p-4">
                        <div class="text-success mb-3">
                            <i class="bi bi-steering" style="font-size: 2.5rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold">Pilotos</h5>
                        <p class="card-text">
                            Gestionar viajes, actualizar ubicación en tiempo real, ver historial
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card feature-card shadow-sm border-0">
                    <div class="card-body text-center p-4">
                        <div class="text-warning mb-3">
                            <i class="bi bi-gear-fill" style="font-size: 2.5rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold">Administradores</h5>
                        <p class="card-text">
                            Gestionar usuarios, buses, reclamos y asignaciones del sistema
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Route Information -->
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-info-circle me-2"></i>Información de la Ruta</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-geo-alt-fill text-primary me-3" style="font-size: 1.5rem;"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold">Ruta</h6>
                                        <p class="mb-0">Cobán ↔ San Cristóbal</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-clock-fill text-primary me-3" style="font-size: 1.5rem;"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold">Frecuencia</h6>
                                        <p class="mb-0">Salidas cada 30 minutos</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-currency-dollar text-primary me-3" style="font-size: 1.5rem;"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold">Tarifa</h6>
                                        <p class="mb-0">Q10.00 por persona</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-telephone-fill text-primary me-3" style="font-size: 1.5rem;"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold">Contacto</h6>
                                        <p class="mb-0">+502 4560-4086</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-2"><strong>ATPE © 2025 - Sistema desarrollado por Diego Israel García Chen</strong></p>
                    <p class="mb-0">Proyecto de Análisis de Sistemas II - Colegio Tecnológico en Informática</p>
                    <p class="mb-0">Créditos: Jonas</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>