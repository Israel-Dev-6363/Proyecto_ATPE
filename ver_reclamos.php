<?php
session_start();
include 'conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador') {
    header("Location: login.php");
    exit();
}

// Primero actualizamos la tabla reclamos para tener 3 estados
$sql_alter = "ALTER TABLE reclamos MODIFY estado ENUM('Pendiente', 'Sin resolver', 'Resuelto') DEFAULT 'Pendiente'";
$conexion->query($sql_alter);

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['cambiar_estado'])) {
        // Cambiar estado del reclamo
        $id_reclamo = $_POST['id_reclamo'];
        $nuevo_estado = $_POST['nuevo_estado'];
        
        $sql = "UPDATE reclamos SET estado = ? WHERE id_reclamo = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $nuevo_estado, $id_reclamo);
        $stmt->execute();
        
    } elseif (isset($_POST['eliminar_reclamo'])) {
        // Eliminar reclamo
        $id_reclamo = $_POST['id_reclamo'];
        
        $sql = "DELETE FROM reclamos WHERE id_reclamo = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_reclamo);
        $stmt->execute();
        
    } elseif (isset($_POST['enviar_respuesta'])) {
        // Enviar respuesta al reclamo
        $id_reclamo = $_POST['id_reclamo'];
        $mensaje = trim($_POST['mensaje_respuesta']);
        
        if (!empty($mensaje)) {
            $sql = "INSERT INTO respuestas_reclamos (id_reclamo, id_usuario, mensaje, es_admin) VALUES (?, ?, ?, TRUE)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("iis", $id_reclamo, $_SESSION['id_usuario'], $mensaje);
            $stmt->execute();
            
            // Cambiar estado a "Sin resolver" cuando el admin responde
            $sql_estado = "UPDATE reclamos SET estado = 'Sin resolver' WHERE id_reclamo = ?";
            $stmt_estado = $conexion->prepare($sql_estado);
            $stmt_estado->bind_param("i", $id_reclamo);
            $stmt_estado->execute();
        }
    }
}

// Obtener todos los reclamos con información de respuestas
$sql_reclamos = "SELECT r.*, u.nombre_completo, u.usuario, b.numero_bus, b.placa,
                 (SELECT COUNT(*) FROM respuestas_reclamos rr WHERE rr.id_reclamo = r.id_reclamo) as total_respuestas,
                 (SELECT COUNT(*) FROM respuestas_reclamos rr WHERE rr.id_reclamo = r.id_reclamo AND rr.es_admin = FALSE) as respuestas_usuario
                 FROM reclamos r 
                 LEFT JOIN usuarios u ON r.id_usuario = u.id_usuario 
                 LEFT JOIN buses b ON r.id_bus = b.id_bus 
                 ORDER BY 
                     CASE 
                         WHEN r.estado = 'Pendiente' THEN 1
                         WHEN r.estado = 'Sin resolver' THEN 2
                         WHEN r.estado = 'Resuelto' THEN 3
                     END,
                     r.fecha_reclamo DESC";
$reclamos = $conexion->query($sql_reclamos);

// Contadores para estadísticas
$sql_stats = "SELECT estado, COUNT(*) as total FROM reclamos GROUP BY estado";
$stats_result = $conexion->query($sql_stats);
$estadisticas = [];
while($stat = $stats_result->fetch_assoc()) {
    $estadisticas[$stat['estado']] = $stat['total'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Gestión de Reclamos</title>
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
        .stats-card {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            border-radius: 10px;
        }
        .table-container {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .table-custom {
            margin-bottom: 0;
            font-size: 0.9rem;
        }
        .table-custom th {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            font-weight: 600;
            vertical-align: middle;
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
        .status-pendiente {
            background-color: #fff3cd !important;
            color: #856404;
        }
        .status-sin-resolver {
            background-color: #f8d7da !important;
            color: #721c24;
        }
        .status-resuelto {
            background-color: #d1ecf1 !important;
            color: #055160;
        }
        .badge-pendiente {
            background: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%);
            color: #2d3436;
        }
        .badge-sin-resolver {
            background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
            color: white;
        }
        .badge-resuelto {
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            color: white;
        }
        .select-status {
            font-size: 0.8rem;
            padding: 2px 8px;
            border-radius: 15px;
        }
        .btn-delete-custom {
            background: linear-gradient(135deg, #e17055 0%, #d63031 100%);
            border: none;
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .btn-delete-custom:hover {
            transform: scale(1.05);
            color: white;
        }
        .btn-chat-custom {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            border: none;
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .btn-chat-custom:hover {
            transform: scale(1.05);
            color: white;
        }
        .legend-item {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            margin: 0 5px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .description-cell {
            max-width: 300px;
            word-wrap: break-word;
            line-height: 1.4;
        }
        .badge-respuestas {
            background: linear-gradient(135deg, #a29bfe 0%, #6c5ce7 100%);
            color: white;
        }
        .badge-nuevas {
            background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
            color: white;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .chat-modal .modal-dialog {
            max-width: 600px;
        }
        .chat-messages {
            max-height: 400px;
            overflow-y: auto;
            padding: 15px;
        }
        .message-admin {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            color: white;
            border-radius: 15px 15px 5px 15px;
            padding: 10px 15px;
            margin: 5px 0;
            max-width: 80%;
            margin-left: auto;
        }
        .message-user {
            background: linear-gradient(135deg, #dfe6e9 0%, #b2bec3 100%);
            color: #2d3436;
            border-radius: 15px 15px 15px 5px;
            padding: 10px 15px;
            margin: 5px 0;
            max-width: 80%;
        }
        .message-time {
            font-size: 0.7rem;
            opacity: 0.7;
            margin-top: 5px;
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
                    <span class="badge bg-success ms-1">Administrador</span>
                </span>
                <a class="nav-link" href="logout.php">
                    <i class="bi bi-box-arrow-right me-1"></i>Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <!-- Header Section -->
        <div class="header-section p-4 mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-6 fw-bold">
                        <i class="bi bi-chat-dots me-3"></i>Gestión de Reclamos
                    </h1>
                    <p class="lead mb-0">Panel administrativo para gestionar reclamos y sistema de chat</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="bg-light bg-opacity-25 p-3 rounded">
                        <h5 class="mb-1">Panel Admin</h5>
                        <p class="mb-0"><?php echo $_SESSION['nombre']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="stats-card p-4 mb-4">
            <h3 class="fw-bold mb-3">
                <i class="bi bi-bar-chart me-2"></i>Estadísticas de Reclamos
            </h3>
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="p-3">
                        <div class="badge-pendiente p-3 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-clock" style="font-size: 1.5rem;"></i>
                        </div>
                        <h4 class="mt-2 fw-bold"><?php echo $estadisticas['Pendiente'] ?? 0; ?></h4>
                        <p class="text-muted mb-0">Pendientes</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3">
                        <div class="badge-sin-resolver p-3 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-x-circle" style="font-size: 1.5rem;"></i>
                        </div>
                        <h4 class="mt-2 fw-bold"><?php echo $estadisticas['Sin resolver'] ?? 0; ?></h4>
                        <p class="text-muted mb-0">Sin Resolver</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3">
                        <div class="badge-resuelto p-3 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-check-circle" style="font-size: 1.5rem;"></i>
                        </div>
                        <h4 class="mt-2 fw-bold"><?php echo $estadisticas['Resuelto'] ?? 0; ?></h4>
                        <p class="text-muted mb-0">Resueltos</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3">
                        <div class="bg-primary p-3 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-clipboard-data text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h4 class="mt-2 fw-bold"><?php echo ($estadisticas['Pendiente'] ?? 0) + ($estadisticas['Sin resolver'] ?? 0) + ($estadisticas['Resuelto'] ?? 0); ?></h4>
                        <p class="text-muted mb-0">Total</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="card card-custom mb-4">
            <div class="card-header" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white;">
                <h4 class="card-title mb-0">
                    <i class="bi bi-list-ul me-2"></i>Lista de Reclamos y Sugerencias
                    <span class="badge bg-light text-dark ms-2"><?php echo $reclamos->num_rows; ?> reclamos</span>
                </h4>
            </div>
            <div class="card-body p-0">
                <?php if ($reclamos->num_rows > 0): ?>
                    <div class="table-container">
                        <div class="table-responsive">
                            <table class="table table-custom table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 12%;">
                                            <i class="bi bi-calendar me-1"></i>Fecha
                                        </th>
                                        <th style="width: 15%;">
                                            <i class="bi bi-person me-1"></i>Usuario
                                        </th>
                                        <th style="width: 10%;">
                                            <i class="bi bi-bus-front me-1"></i>Bus
                                        </th>
                                        <th style="width: 30%;">
                                            <i class="bi bi-chat-text me-1"></i>Descripción
                                        </th>
                                        <th style="width: 12%;">
                                            <i class="bi bi-flag me-1"></i>Estado
                                        </th>
                                        <th style="width: 10%;">
                                            <i class="bi bi-chat me-1"></i>Chat
                                        </th>
                                        <th style="width: 11%;">
                                            <i class="bi bi-gear me-1"></i>Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($reclamo = $reclamos->fetch_assoc()): ?>
                                    <tr class="
                                        <?php 
                                        switch($reclamo['estado']) {
                                            case 'Pendiente': echo 'status-pendiente'; break;
                                            case 'Sin resolver': echo 'status-sin-resolver'; break;
                                            case 'Resuelto': echo 'status-resuelto'; break;
                                        }
                                        ?>">
                                        <td>
                                            <div class="fw-bold"><?php echo date('d/m/Y', strtotime($reclamo['fecha_reclamo'])); ?></div>
                                            <small class="text-muted"><?php echo date('H:i', strtotime($reclamo['fecha_reclamo'])); ?></small>
                                        </td>
                                        <td>
                                            <div class="fw-bold"><?php echo $reclamo['nombre_completo']; ?></div>
                                            <small class="text-muted">
                                                <i class="bi bi-at me-1"></i><?php echo $reclamo['usuario']; ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($reclamo['id_bus']): ?>
                                                <div class="fw-bold text-primary">
                                                    <i class="bi bi-bus-front-fill me-1"></i><?php echo $reclamo['numero_bus']; ?>
                                                </div>
                                                <small class="text-muted"><?php echo $reclamo['placa']; ?></small>
                                            <?php else: ?>
                                                <span class="text-muted fst-italic">
                                                    <i class="bi bi-question-circle me-1"></i>No específico
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="description-cell">
                                            <?php echo nl2br(htmlspecialchars($reclamo['descripcion'])); ?>
                                        </td>
                                        <td>
                                            <form method="POST" action="ver_reclamos.php" style="display: inline;">
                                                <input type="hidden" name="id_reclamo" value="<?php echo $reclamo['id_reclamo']; ?>">
                                                <select name="nuevo_estado" onchange="this.form.submit()" class="form-select select-status">
                                                    <option value="Pendiente" <?php echo $reclamo['estado'] == 'Pendiente' ? 'selected' : ''; ?>>
                                                        ⏳ Pendiente
                                                    </option>
                                                    <option value="Sin resolver" <?php echo $reclamo['estado'] == 'Sin resolver' ? 'selected' : ''; ?>>
                                                        ❌ Sin resolver
                                                    </option>
                                                    <option value="Resuelto" <?php echo $reclamo['estado'] == 'Resuelto' ? 'selected' : ''; ?>>
                                                        ✅ Resuelto
                                                    </option>
                                                </select>
                                                <input type="hidden" name="cambiar_estado" value="1">
                                            </form>
                                        </td>
                                        <td>
                                            <?php if ($reclamo['total_respuestas'] > 0): ?>
                                                <span class="badge badge-respuestas">
                                                    <i class="bi bi-chat-text me-1"></i><?php echo $reclamo['total_respuestas']; ?>
                                                    <?php if ($reclamo['respuestas_usuario'] > 0): ?>
                                                        <span class="badge-nuevas ms-1">+<?php echo $reclamo['respuestas_usuario']; ?></span>
                                                    <?php endif; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-chat me-1"></i>0
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <!-- Botón para abrir chat -->
                                                <button type="button" class="btn btn-chat-custom" 
                                                        onclick="abrirChat(<?php echo $reclamo['id_reclamo']; ?>, '<?php echo addslashes($reclamo['nombre_completo']); ?>')">
                                                    <i class="bi bi-chat-dots"></i>
                                                </button>
                                                
                                                <!-- Botón eliminar -->
                                                <form method="POST" action="ver_reclamos.php" style="display: inline;">
                                                    <input type="hidden" name="id_reclamo" value="<?php echo $reclamo['id_reclamo']; ?>">
                                                    <button type="submit" name="eliminar_reclamo" 
                                                            onclick="return confirm('¿Estás seguro de eliminar este reclamo? Se eliminarán todas las respuestas del chat.')"
                                                            class="btn btn-delete-custom"
                                                            title="Eliminar reclamo">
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
                <?php else: ?>
                    <div class="text-center p-5">
                        <div class="mb-3">
                            <i class="bi bi-inbox" style="font-size: 4rem; color: #6c757d;"></i>
                        </div>
                        <h4 class="text-muted">No hay reclamos registrados</h4>
                        <p class="text-muted">Los reclamos de usuarios aparecerán aquí cuando se generen.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Modal para Chat -->
        <div class="modal fade" id="chatModal" tabindex="-1" aria-labelledby="chatModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header" style="background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%); color: white;">
                        <h5 class="modal-title" id="chatModalLabel">
                            <i class="bi bi-chat-dots me-2"></i>Chat de Reclamo
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <h6 id="usuarioChat" class="fw-bold"></h6>
                        </div>
                        
                        <div class="chat-messages bg-light rounded" id="chatMessages">
                            <!-- Los mensajes se cargarán aquí via AJAX -->
                            <div class="text-center p-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Cargando mensajes...</span>
                                </div>
                                <p class="text-muted mt-2">Cargando mensajes...</p>
                            </div>
                        </div>
                        
                        <form method="POST" action="ver_reclamos.php" class="mt-3" id="formRespuesta">
                            <input type="hidden" name="id_reclamo" id="idReclamoChat">
                            <div class="input-group">
                                <textarea class="form-control" name="mensaje_respuesta" id="mensaje_respuesta" 
                                          placeholder="Escribe tu respuesta..." rows="2" required></textarea>
                                <button type="submit" name="enviar_respuesta" class="btn btn-primary">
                                    <i class="bi bi-send"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Legend -->
        <div class="card card-custom mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-palette me-2"></i>Leyenda de Estados
                </h6>
                <div class="text-center">
                    <span class="legend-item status-pendiente">
                        <i class="bi bi-clock me-1"></i>Pendiente
                    </span>
                    <span class="legend-item status-sin-resolver">
                        <i class="bi bi-x-circle me-1"></i>Sin resolver
                    </span>
                    <span class="legend-item status-resuelto">
                        <i class="bi bi-check-circle me-1"></i>Resuelto
                    </span>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <a href="dashboard.php" class="btn btn-outline-primary btn-custom w-100">
                    <i class="bi bi-arrow-left me-2"></i>Dashboard
                </a>
            </div>
            <div class="col-md-3">
                <a href="admin_usuarios.php" class="btn btn-outline-success btn-custom w-100">
                    <i class="bi bi-people me-2"></i>Gestionar Usuarios
                </a>
            </div>
            <div class="col-md-3">
                <a href="admin_buses.php" class="btn btn-outline-warning btn-custom w-100">
                    <i class="bi bi-bus-front me-2"></i>Gestionar Buses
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
                <small>Panel de administración de reclamos con sistema de chat</small>
            </p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS for Chat System -->
    <script>
        let reclamoActual = null;
        let chatModal = null;
        
        // Inicializar el modal cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', function() {
            chatModal = new bootstrap.Modal(document.getElementById('chatModal'));
        });
        
        function abrirChat(idReclamo, usuario) {
            reclamoActual = idReclamo;
            document.getElementById('usuarioChat').textContent = 'Chat con: ' + usuario;
            document.getElementById('idReclamoChat').value = idReclamo;
            
            // Mostrar el modal
            chatModal.show();
            
            // Cargar mensajes existentes
            cargarMensajes(idReclamo);
        }
        
        function cargarMensajes(idReclamo) {
            if (!idReclamo || idReclamo <= 0) {
                document.getElementById('chatMessages').innerHTML = '<div class="alert alert-danger">Error: ID de reclamo inválido</div>';
                return;
            }
            
            fetch('cargar_mensajes.php?id_reclamo=' + idReclamo)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor: ' + response.status);
                    }
                    return response.text();
                })
                .then(data => {
                    document.getElementById('chatMessages').innerHTML = data;
                    // Scroll al final de los mensajes
                    const chatContainer = document.getElementById('chatMessages');
                    chatContainer.scrollTop = chatContainer.scrollHeight;
                })
                .catch(error => {
                    console.error('Error al cargar mensajes:', error);
                    document.getElementById('chatMessages').innerHTML = `
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Error al cargar mensajes: ${error.message}
                        </div>
                    `;
                });
        }
        
        // Auto-refresh del chat cada 5 segundos cuando el modal está abierto
        setInterval(() => {
            if (reclamoActual && document.getElementById('chatModal').classList.contains('show')) {
                cargarMensajes(reclamoActual);
            }
        }, 5000);

        // Recargar la página después de enviar una respuesta para ver los cambios
        document.getElementById('formRespuesta').addEventListener('submit', function() {
            setTimeout(() => {
                location.reload();
            }, 1000);
        });

        // Table row hover effects
        document.querySelectorAll('.table-custom tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.01)';
                this.style.zIndex = '1';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
                this.style.zIndex = 'auto';
            });
        });

        // Limpiar cuando se cierra el modal
        document.getElementById('chatModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('mensaje_respuesta').value = '';
            reclamoActual = null;
        });
    </script>
</body>
</html>