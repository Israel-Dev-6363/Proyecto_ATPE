<?php
session_start();
include 'conexion.php';

// Si ya está logueado, redirigir según su rol
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit();
}

// Procesar formulario de login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario']);
    $contrasena = $_POST['contrasena'];
    
    // Buscar usuario en la base de datos
    $sql = "SELECT u.*, r.nombre_rol 
            FROM usuarios u 
            INNER JOIN roles r ON u.id_rol = r.id_rol 
            WHERE u.usuario = ? AND u.estado = 'Activo'";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows == 1) {
        $usuario_data = $resultado->fetch_assoc();
        
        // ✅ VERIFICACIÓN UNIFICADA - Solo con password_verify
        if (password_verify($contrasena, $usuario_data['contrasena'])) {
            // Login exitoso
            $_SESSION['usuario'] = $usuario_data['usuario'];
            $_SESSION['nombre'] = $usuario_data['nombre_completo'];
            $_SESSION['rol'] = $usuario_data['nombre_rol'];
            $_SESSION['id_usuario'] = $usuario_data['id_usuario'];
            
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado o inactivo";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Iniciar Sesión</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <!-- Botón para regresar a index.php -->
                <div class="text-start mb-3">
                    <a href="index.php" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Volver al Inicio
                    </a>
                </div>

                <div class="card login-card">
                    <div class="card-header login-header text-center py-4">
                        <i class="bi bi-bus-front display-4 d-block mb-2"></i>
                        <h2 class="mb-0">ATPE</h2>
                        <p class="mb-0 opacity-75">Sistema de Transporte</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <h4 class="card-title text-center mb-4">Iniciar Sesión</h4>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="login.php">
                            <div class="mb-3">
                                <label for="usuario" class="form-label">
                                    <i class="bi bi-person me-1"></i>Usuario
                                </label>
                                <input type="text" class="form-control form-control-lg" 
                                       id="usuario" name="usuario" 
                                       placeholder="Ingresa tu usuario" 
                                       required autofocus>
                            </div>
                            
                            <div class="mb-4">
                                <label for="contrasena" class="form-label">
                                    <i class="bi bi-lock me-1"></i>Contraseña
                                </label>
                                <input type="password" class="form-control form-control-lg" 
                                       id="contrasena" name="contrasena" 
                                       placeholder="Ingresa tu contraseña" 
                                       required>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-login btn-lg text-white">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-2">¿No tienes cuenta?</p>
                            <a href="registro.php" class="btn btn-outline-primary">
                                <i class="bi bi-person-plus me-1"></i>Regístrate aquí
                            </a>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <small class="text-white opacity-75">
                        ATPE © 2025 - Sistema de Transporte Extraurbano
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>