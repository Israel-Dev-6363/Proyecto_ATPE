<?php
session_start();
include 'conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador') {
    exit('<div class="alert alert-danger">Acceso denegado</div>');
}

// Verificar que el parámetro id_reclamo existe y es válido
if (!isset($_GET['id_reclamo']) || empty($_GET['id_reclamo'])) {
    exit('<div class="alert alert-warning">Error: ID de reclamo no especificado</div>');
}

$id_reclamo = intval($_GET['id_reclamo']);

if ($id_reclamo <= 0) {
    exit('<div class="alert alert-warning">Error: ID de reclamo inválido</div>');
}

try {
    // Obtener mensajes del chat
    $sql_mensajes = "SELECT rr.*, u.nombre_completo, u.usuario 
                     FROM respuestas_reclamos rr 
                     JOIN usuarios u ON rr.id_usuario = u.id_usuario 
                     WHERE rr.id_reclamo = ? 
                     ORDER BY rr.fecha_respuesta ASC";
    $stmt = $conexion->prepare($sql_mensajes);
    $stmt->bind_param("i", $id_reclamo);
    $stmt->execute();
    $mensajes = $stmt->get_result();
    
    if ($mensajes->num_rows > 0) {
        while($mensaje = $mensajes->fetch_assoc()) {
            if ($mensaje['es_admin']) {
                echo '<div class="message-admin">';
                echo '<div class="fw-bold"><i class="bi bi-shield-check me-1"></i>Administrador</div>';
            } else {
                echo '<div class="message-user">';
                echo '<div class="fw-bold"><i class="bi bi-person me-1"></i>' . htmlspecialchars($mensaje['nombre_completo']) . '</div>';
            }
            
            echo '<div>' . nl2br(htmlspecialchars($mensaje['mensaje'])) . '</div>';
            echo '<div class="message-time">' . date('d/m/Y H:i', strtotime($mensaje['fecha_respuesta'])) . '</div>';
            echo '</div>';
        }
    } else {
        echo '<div class="text-center p-4">';
        echo '<i class="bi bi-chat-text display-4 text-muted mb-3"></i>';
        echo '<p class="text-muted">No hay mensajes en este chat</p>';
        echo '<small class="text-muted">Sé el primero en enviar un mensaje</small>';
        echo '</div>';
    }
    
} catch (Exception $e) {
    error_log("Error en cargar_mensajes.php: " . $e->getMessage());
    echo '<div class="alert alert-danger">Error al cargar los mensajes</div>';
}
?>