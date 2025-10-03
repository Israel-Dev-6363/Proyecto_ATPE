<?php
session_start();
include 'conexion.php';

// Si ya está logueado, redirigir
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit();
}

// Procesar registro
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $usuario = trim($_POST['usuario']);
    $contrasena = $_POST['contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];
    
    // Validaciones
    if ($contrasena !== $confirmar_contrasena) {
        $error = "Las contraseñas no coinciden";
    } else {
        // Verificar si usuario ya existe
        $sql_check = "SELECT id_usuario FROM usuarios WHERE usuario = ?";
        $stmt_check = $conexion->prepare($sql_check);
        $stmt_check->bind_param("s", $usuario);
        $stmt_check->execute();
        
        if ($stmt_check->get_result()->num_rows > 0) {
            $error = "El usuario ya existe";
        } else {
            // Insertar nuevo usuario (rol = Usuario = id_rol 3)
            $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $id_rol = 3; // Rol de Usuario normal
            
            $sql_insert = "INSERT INTO usuarios (nombre_completo, usuario, contrasena, id_rol) VALUES (?, ?, ?, ?)";
            $stmt_insert = $conexion->prepare($sql_insert);
            $stmt_insert->bind_param("sssi", $nombre, $usuario, $contrasena_hash, $id_rol);
            
            if ($stmt_insert->execute()) {
                $exito = "Usuario registrado correctamente. <a href='login.php'>Iniciar sesión</a>";
            } else {
                $error = "Error al registrar usuario";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>ATPE - Registro de Usuario</title>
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
        .register-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-register:hover {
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

                <div class="card register-card">
                    <div class="card-header register-header text-center py-4">
                        <i class="bi bi-person-plus display-4 d-block mb-2"></i>
                        <h2 class="mb-0">ATPE</h2>
                        <p class="mb-0 opacity-75">Crear Nueva Cuenta</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <h4 class="card-title text-center mb-4">Registro de Usuario</h4>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($exito)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i><?php echo $exito; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="registro.php">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">
                                    <i class="bi bi-person me-1"></i>Nombre Completo
                                </label>
                                <input type="text" class="form-control form-control-lg" 
                                       id="nombre" name="nombre" 
                                       placeholder="Ingresa tu nombre completo" 
                                       required autofocus>
                            </div>
                            
                            <div class="mb-3">
                                <label for="usuario" class="form-label">
                                    <i class="bi bi-at me-1"></i>Usuario
                                </label>
                                <input type="text" class="form-control form-control-lg" 
                                       id="usuario" name="usuario" 
                                       placeholder="Elige un nombre de usuario" 
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="contrasena" class="form-label">
                                    <i class="bi bi-lock me-1"></i>Contraseña
                                </label>
                                <input type="password" class="form-control form-control-lg" 
                                       id="contrasena" name="contrasena" 
                                       placeholder="Crea una contraseña segura" 
                                       required minlength="6">
                                <div class="form-text">Mínimo 6 caracteres</div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="confirmar_contrasena" class="form-label">
                                    <i class="bi bi-lock-fill me-1"></i>Confirmar Contraseña
                                </label>
                                <input type="password" class="form-control form-control-lg" 
                                       id="confirmar_contrasena" name="confirmar_contrasena" 
                                       placeholder="Repite tu contraseña" 
                                       required>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-register btn-lg text-white">
                                    <i class="bi bi-person-plus me-2"></i>Registrarse
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-2">¿Ya tienes cuenta?</p>
                            <a href="login.php" class="btn btn-outline-primary">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Inicia sesión aquí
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