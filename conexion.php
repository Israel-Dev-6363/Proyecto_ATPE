<?php
// conexion.php - Conexión a la base de datos ATPE (Puerto 3307)
$servidor = "localhost";
$usuario = "root";
$password = "";  // Déjalo vacío como tienes en XAMPP
$basedatos = "atpe_db";
$puerto = 3307;  // ⬅️ ESPECIFICAR EL PUERTO 3307

// Crear conexión
try {
    $conexion = new mysqli($servidor, $usuario, $password, $basedatos, $puerto);
    
    // Verificar conexión
    if ($conexion->connect_error) {
        throw new Exception("Error de conexión: " . $conexion->connect_error);
    }
    
    // Configurar charset
    $conexion->set_charset("utf8");
    
    // echo "✅ Conexión exitosa - Puerto 3307"; // (Puedes descomentar para probar)
    
} catch (Exception $e) {
    die("Error de base de datos: " . $e->getMessage());
}
?>