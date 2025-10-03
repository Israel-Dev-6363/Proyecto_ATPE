<?php
session_start();
include 'conexion.php';

// Verificar si está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Procesar respuesta del usuario
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enviar_respuesta'])) {
    $id_reclamo = $_POST['id_reclamo'];
    $mensaje = trim($_POST['mensaje_respuesta']);
    
    if (!empty($mensaje)) {
        $sql = "INSERT INTO respuestas_reclamos (id_reclamo, id_usuario, mensaje, es_admin) VALUES (?, ?, ?, FALSE)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iis", $id_reclamo, $_SESSION['id_usuario'], $mensaje);
        $stmt->execute();
        
        // Recargar para ver el mensaje
        header("Location: usuario_reclamos_chat.php?id=" . $id_reclamo);
        exit();
    }
}

// Obtener reclamos del usuario actual
$sql_reclamos = "SELECT r.*, b.numero_bus, b.placa,
                 (SELECT COUNT(*) FROM respuestas_reclamos rr WHERE rr.id_reclamo = r.id_reclamo AND rr.es_admin = TRUE) as respuestas_admin,
                 (SELECT MAX(fecha_respuesta) FROM respuestas_reclamos rr WHERE rr.id_reclamo = r.id_reclamo AND rr.es_admin = TRUE) as ultima_respuesta
                 FROM reclamos r 
                 LEFT JOIN buses b ON r.id_bus = b.id_bus 
                 WHERE r.id_usuario = ? 
                 ORDER BY r.fecha_reclamo DESC";
$stmt = $conexion->prepare($sql_reclamos);
$stmt->bind_param("i", $_SESSION['id_usuario']);
$stmt->execute();
$reclamos = $stmt->get_result();

// Si hay un ID específico en la URL, cargar ese chat
$reclamo_actual = null;
$mensajes_actual = null;
if (isset($_GET['id'])) {
    $id_reclamo = intval($_GET['id']);
    
    // Verificar que el reclamo pertenece al usuario
    $sql_reclamo = "SELECT r.*, b.numero_bus, b.placa 
                    FROM reclamos r 
                    LEFT JOIN buses b ON r.id_bus = b.id_bus 
                    WHERE r.id_reclamo = ? AND r.id_usuario = ?";
    $stmt = $conexion->prepare($sql_reclamo);
    $stmt->bind_param("ii", $id_reclamo, $_SESSION['id_usuario']);
    $stmt->execute();
    $reclamo_actual = $stmt->get_result()->fetch_assoc();
    
    if ($reclamo_actual) {
        // Obtener mensajes del chat
        $sql_mensajes = "SELECT rr.*, u.nombre_completo, u.usuario 
                         FROM respuestas_reclamos rr 
                         JOIN usuarios u ON rr.id_usuario = u.id_usuario 
                         WHERE rr.id_reclamo = ? 
                         ORDER BY rr.fecha_respuesta ASC";
        $stmt = $conexion->prepare($sql_mensajes);
        $stmt->bind_param("i", $id_reclamo);
        $stmt->execute();
        $mensajes_actual = $stmt->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Mis Reclamos y Chat</title>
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
        .chat-container {
            max-height: 500px;
            overflow-y: auto;
            padding: 15px;
        }
        .message-admin {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            color: white;
            border-radius: 15px 15px 5px 15px;
            padding: 10px 15px;
            margin: 10px 0;
            max-width: 80%;
            margin-left: auto;
        }
        .message-user {
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            color: white;
            border-radius: 15px 15px 15px 5px;
            padding: 10px 15px;
            margin: 10px 0;
            max-width: 80%;
        }
        .message-time {
            font-size: 0.7rem;
            opacity: 0.8;
            margin-top: 5px;
        }
        .badge-nuevo {
            background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .reclamo-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .reclamo-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .status-pendiente { border-left: 4px solid #ffc107; }
        .status-sin-resolver { border-left: 4px solid #fd7e14; }
        .status-resuelto { border-left: 4px solid #20c997; }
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
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold text-primary">
                    <i class="bi bi-chat-dots me-2"></i>Mis Reclamos y Chat
                </h1>
                <p class="text-muted">Comunícate con el administrador sobre tus reclamos</p>
            </div>
            <div>
                <a href="usuario_reclamos.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-plus-circle me-1"></i>Nuevo Reclamo
                </a>
                <a href="dashboard.php" class="btn btn-primary">
                    <i class="bi bi-arrow-left me-1"></i>Dashboard
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Lista de Reclamos -->
            <div class="col-lg-4">
                <div class="card card-custom mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-list-ul me-2"></i>Mis Reclamos
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if ($reclamos->num_rows > 0): ?>
                            <div class="list-group list-group-flush">
                                <?php while($reclamo = $reclamos->fetch_assoc()): 
                                    $is_active = isset($reclamo_actual) && $reclamo_actual['id_reclamo'] == $reclamo['id_reclamo'];
                                    $has_new = $reclamo['respuestas_admin'] > 0;
                                ?>
                                <a href="usuario_reclamos_chat.php?id=<?php echo $reclamo['id_reclamo']; ?>" 
                                   class="list-group-item list-group-item-action reclamo-card <?php echo $is_active ? 'active' : ''; ?> status-<?php echo str_replace(' ', '-', strtolower($reclamo['estado'])); ?>">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">
                                            <?php if ($reclamo['id_bus']): ?>
                                                <i class="bi bi-bus-front me-1"></i><?php echo $reclamo['numero_bus']; ?>
                                            <?php else: ?>
                                                <i class="bi bi-chat-text me-1"></i>General
                                            <?php endif; ?>
                                        </h6>
                                        <div>
                                            <?php if ($has_new): ?>
                                                <span class="badge badge-nuevo">
                                                    <i class="bi bi-star-fill me-1"></i><?php echo $reclamo['respuestas_admin']; ?>
                                                </span>
                                            <?php endif; ?>
                                            <small><?php echo date('d/m', strtotime($reclamo['fecha_reclamo'])); ?></small>
                                        </div>
                                    </div>
                                    <p class="mb-1 text-truncate"><?php echo htmlspecialchars($reclamo['descripcion']); ?></p>
                                    <small>
                                        <span class="badge bg-<?php 
                                            switch($reclamo['estado']) {
                                                case 'Pendiente': echo 'warning'; break;
                                                case 'Sin resolver': echo 'danger'; break;
                                                case 'Resuelto': echo 'success'; break;
                                            }
                                        ?>"><?php echo $reclamo['estado']; ?></span>
                                        <?php if ($reclamo['ultima_respuesta']): ?>
                                            <span class="text-muted">Última respuesta: <?php echo date('H:i', strtotime($reclamo['ultima_respuesta'])); ?></span>
                                        <?php endif; ?>
                                    </small>
                                </a>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center p-4">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                                <p class="text-muted mt-3">No tienes reclamos</p>
                                <a href="usuario_reclamos.php" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i>Crear Primer Reclamo
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Chat Area -->
            <div class="col-lg-8">
                <?php if ($reclamo_actual): ?>
                    <div class="card card-custom">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">
                                    <i class="bi bi-chat-text me-2"></i>Chat del Reclamo
                                </h5>
                                <small class="text-muted">
                                    <?php if ($reclamo_actual['id_bus']): ?>
                                        Bus: <?php echo $reclamo_actual['numero_bus']; ?> - <?php echo $reclamo_actual['placa']; ?> | 
                                    <?php endif; ?>
                                    Estado: <span class="badge bg-<?php 
                                        switch($reclamo_actual['estado']) {
                                            case 'Pendiente': echo 'warning'; break;
                                            case 'Sin resolver': echo 'danger'; break;
                                            case 'Resuelto': echo 'success'; break;
                                        }
                                    ?>"><?php echo $reclamo_actual['estado']; ?></span>
                                </small>
                            </div>
                            <div>
                                <span class="badge bg-info">
                                    <i class="bi bi-calendar me-1"></i><?php echo date('d/m/Y', strtotime($reclamo_actual['fecha_reclamo'])); ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <!-- Mensajes del Chat -->
                            <div class="chat-container bg-light">
                                <?php if ($mensajes_actual && $mensajes_actual->num_rows > 0): ?>
                                    <?php while($mensaje = $mensajes_actual->fetch_assoc()): ?>
                                        <?php if ($mensaje['es_admin']): ?>
                                            <div class="message-admin">
                                                <div class="fw-bold"><i class="bi bi-shield-check me-1"></i>Administrador ATPE</div>
                                                <div><?php echo nl2br(htmlspecialchars($mensaje['mensaje'])); ?></div>
                                                <div class="message-time"><?php echo date('d/m/Y H:i', strtotime($mensaje['fecha_respuesta'])); ?></div>
                                            </div>
                                        <?php else: ?>
                                            <div class="message-user">
                                                <div class="fw-bold"><i class="bi bi-person me-1"></i>Tú</div>
                                                <div><?php echo nl2br(htmlspecialchars($mensaje['mensaje'])); ?></div>
                                                <div class="message-time"><?php echo date('d/m/Y H:i', strtotime($mensaje['fecha_respuesta'])); ?></div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <div class="text-center p-4">
                                        <i class="bi bi-chat-text display-4 text-muted"></i>
                                        <p class="text-muted mt-3">No hay mensajes en este chat</p>
                                        <p class="text-muted">Envía un mensaje para iniciar la conversación</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Formulario de Respuesta -->
                            <div class="p-3 border-top">
                                <form method="POST" action="usuario_reclamos_chat.php">
                                    <input type="hidden" name="id_reclamo" value="<?php echo $reclamo_actual['id_reclamo']; ?>">
                                    <div class="input-group">
                                        <textarea class="form-control" name="mensaje_respuesta" 
                                                  placeholder="Escribe tu respuesta al administrador..." 
                                                  rows="2" required></textarea>
                                        <button type="submit" name="enviar_respuesta" class="btn btn-success">
                                            <i class="bi bi-send me-1"></i>Enviar
                                        </button>
                                    </div>
                                    <small class="text-muted">El administrador recibirá tu mensaje y te responderá pronto.</small>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card card-custom">
                        <div class="card-body text-center p-5">
                            <i class="bi bi-chat-left-text display-1 text-muted"></i>
                            <h4 class="text-muted mt-3">Selecciona un reclamo</h4>
                            <p class="text-muted">Haz clic en uno de tus reclamos de la lista para ver el chat</p>
                            <?php if ($reclamos->num_rows == 0): ?>
                                <a href="usuario_reclamos.php" class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-circle me-1"></i>Crear Mi Primer Reclamo
                                </a>
                            <?php endif; ?>
                        </div>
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
                <a href="usuario_reclamos.php" class="btn btn-primary me-2">
                    <i class="bi bi-plus-circle me-1"></i>Nuevo Reclamo
                </a>
                <a href="usuario_buses.php" class="btn btn-info">
                    <i class="bi bi-bus-front me-1"></i>Ver Buses
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script para scroll al final del chat -->
    <script>
        <?php if ($reclamo_actual): ?>
        // Scroll al final del chat
        window.addEventListener('load', function() {
            const chatContainer = document.querySelector('.chat-container');
            if (chatContainer) {
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>