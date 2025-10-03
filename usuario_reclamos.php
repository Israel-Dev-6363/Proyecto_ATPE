<?php
session_start();
include 'conexion.php';

// Verificar si está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Procesar reclamo
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enviar_reclamo'])) {
    $descripcion = trim($_POST['descripcion']);
    $id_bus = $_POST['id_bus'];
    
    if (!empty($descripcion)) {
        // Si id_bus está vacío, lo convertimos a NULL
        if ($id_bus === "") {
            $id_bus = NULL;
        }
        
        $sql = "INSERT INTO reclamos (id_usuario, id_bus, descripcion) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iis", $_SESSION['id_usuario'], $id_bus, $descripcion);
        
        if ($stmt->execute()) {
            $exito = "✅ Reclamo enviado correctamente";
        } else {
            $error = "Error al enviar el reclamo: " . $conexion->error;
        }
    } else {
        $error = "Por favor describe tu reclamo";
    }
}

// Obtener buses para el select
$sql_buses = "SELECT * FROM buses WHERE estado = 'Activo' ORDER BY numero_bus";
$buses = $conexion->query($sql_buses);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Hacer Reclamo</title>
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
        .form-card {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 15px;
            padding: 30px;
        }
        .btn-custom {
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .form-control-custom {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .form-control-custom:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .alert-custom {
            border-radius: 10px;
            border: none;
            font-weight: 500;
        }
        .info-cards {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            border-radius: 10px;
            padding: 20px;
        }
        .info-item {
            background: rgba(255,255,255,0.3);
            border-radius: 8px;
            padding: 15px;
            margin: 10px 0;
        }
        .form-floating-custom {
            position: relative;
        }
        .form-floating-custom .form-control {
            height: 120px;
            padding-top: 25px;
        }
        .form-floating-custom label {
            padding-top: 15px;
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
                        <i class="bi bi-chat-left-text me-3"></i>Sistema de Reclamos
                    </h1>
                    <p class="lead mb-0">Comparte tu experiencia y ayúdanos a mejorar nuestro servicio</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="bg-light bg-opacity-25 p-3 rounded">
                        <h5 class="mb-1">Usuario Activo</h5>
                        <p class="mb-0"><?php echo $_SESSION['nombre']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-custom d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-3" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>Error:</strong> <?php echo $error; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($exito)): ?>
            <div class="alert alert-success alert-custom d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-3" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>¡Éxito!</strong> <?php echo $exito; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Form Section -->
            <div class="col-lg-8">
                <div class="card card-custom">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <h4 class="card-title mb-0">
                            <i class="bi bi-plus-circle me-2"></i>Hacer un Reclamo o Sugerencia
                        </h4>
                    </div>
                    <div class="card-body p-0">
                        <div class="form-card">
                            <form method="POST" action="usuario_reclamos.php">
                                <div class="row">
                                    <div class="col-12 mb-4">
                                        <label for="id_bus" class="form-label fw-bold">
                                            <i class="bi bi-bus-front me-2"></i>Seleccionar Bus (opcional):
                                        </label>
                                        <select name="id_bus" id="id_bus" class="form-select form-control-custom">
                                            <option value="">-- No específico / Reclamo general --</option>
                                            <?php while($bus = $buses->fetch_assoc()): ?>
                                                <option value="<?php echo $bus['id_bus']; ?>">
                                                    🚌 Bus #<?php echo $bus['numero_bus']; ?> - <?php echo $bus['placa']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                        <div class="form-text">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Si tu reclamo es sobre un bus específico, selecciónalo de la lista.
                                        </div>
                                    </div>
                                    
                                    <div class="col-12 mb-4">
                                        <div class="form-floating-custom">
                                            <textarea name="descripcion" 
                                                      id="descripcion" 
                                                      class="form-control form-control-custom" 
                                                      placeholder="Describe tu reclamo, queja o sugerencia..." 
                                                      required
                                                      style="height: 120px;"></textarea>
                                            <label for="descripcion" class="form-label fw-bold">
                                                <i class="bi bi-chat-dots me-2"></i>Descripción del reclamo/sugerencia:
                                            </label>
                                        </div>
                                        <div class="form-text">
                                            <i class="bi bi-lightbulb me-1"></i>
                                            Sé específico en tu descripción. Incluye fecha, hora y detalles relevantes.
                                        </div>
                                    </div>
                                    
                                    <div class="col-12 text-center">
                                        <button type="submit" name="enviar_reclamo" class="btn btn-primary btn-custom btn-lg">
                                            <i class="bi bi-send me-2"></i>Enviar Reclamo
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Information Section -->
            <div class="col-lg-4">
                <div class="info-cards">
                    <h5 class="fw-bold mb-3 text-center">
                        <i class="bi bi-info-circle me-2"></i>Información Importante
                    </h5>
                    
                    <div class="info-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-clock me-2 text-primary"></i>Tiempo de Respuesta
                        </h6>
                        <p class="mb-0 small">Responderemos tu reclamo en un máximo de 24 horas hábiles.</p>
                    </div>
                    
                    <div class="info-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-shield-check me-2 text-success"></i>Confidencialidad
                        </h6>
                        <p class="mb-0 small">Tu información personal será tratada de forma confidencial.</p>
                    </div>
                    
                    <div class="info-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-heart me-2 text-danger"></i>Mejora Continua
                        </h6>
                        <p class="mb-0 small">Tus comentarios nos ayudan a mejorar nuestro servicio.</p>
                    </div>
                    
                    <div class="info-item">
                        <h6 class="fw-bold">
                            <i class="bi bi-telephone me-2 text-info"></i>Contacto Directo
                        </h6>
                        <p class="mb-0 small">Para urgencias: +502 4560-4086</p>
                    </div>
                </div>
                
                <!-- Quick Tips -->
                <div class="card card-custom mt-3">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary mb-3">
                            <i class="bi bi-lightbulb me-2"></i>Consejos para tu Reclamo
                        </h6>
                        <ul class="list-unstyled small">
                            <li class="mb-2">
                                <i class="bi bi-check text-success me-2"></i>
                                Incluye fecha y hora del incidente
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check text-success me-2"></i>
                                Menciona el número del bus si aplica
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check text-success me-2"></i>
                                Sé claro y específico en tu descripción
                            </li>
                            <li class="mb-0">
                                <i class="bi bi-check text-success me-2"></i>
                                Las sugerencias también son bienvenidas
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="row g-3 my-4">
            <div class="col-md-3">
                <a href="dashboard.php" class="btn btn-outline-primary btn-custom w-100">
                    <i class="bi bi-arrow-left me-2"></i>Dashboard
                </a>
            </div>
            <div class="col-md-3">
                <a href="usuario_buses.php" class="btn btn-outline-success btn-custom w-100">
                    <i class="bi bi-bus-front me-2"></i>Ver Buses
                </a>
            </div>
            <div class="col-md-3">
                <a href="servicio_cliente.php" class="btn btn-outline-info btn-custom w-100">
                    <i class="bi bi-headset me-2"></i>Servicio Cliente
                </a>
            </div>
            <div class="col-md-3">
                <a href="logout.php" class="btn btn-outline-danger btn-custom w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-5 pt-4 border-top">
            <p class="text-muted">
                <i class="bi bi-bus-front me-1"></i>ATPE - Sistema de Transporte Extraurbano
                <br>
                <small>Tu opinión es importante para nosotros</small>
            </p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS for form enhancements -->
    <script>
        // Auto-resize textarea
        document.getElementById('descripcion').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.max(120, this.scrollHeight) + 'px';
        });
        
        // Character counter for textarea
        document.getElementById('descripcion').addEventListener('input', function() {
            const maxLength = 500;
            const currentLength = this.value.length;
            
            // Create or update character counter
            let counter = document.getElementById('char-counter');
            if (!counter) {
                counter = document.createElement('div');
                counter.id = 'char-counter';
                counter.className = 'form-text text-end';
                this.parentNode.appendChild(counter);
            }
            
            counter.innerHTML = `<i class="bi bi-pencil me-1"></i>${currentLength}/${maxLength} caracteres`;
            
            if (currentLength > maxLength * 0.9) {
                counter.className = 'form-text text-end text-warning';
            } else {
                counter.className = 'form-text text-end text-muted';
            }
        });
    </script>
</body>
</html>