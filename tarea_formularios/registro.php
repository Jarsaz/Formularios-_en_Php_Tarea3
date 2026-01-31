<?php
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario    = trim($_POST['usuario'] ?? '');
    $correo     = trim($_POST['correo'] ?? '');
    $clave      = trim($_POST['clave'] ?? '');
    $confirmar  = trim($_POST['confirmar'] ?? '');

    // Validar campos vacíos
    if (empty($usuario) || empty($correo) || empty($clave) || empty($confirmar)) {
        $error = "Todos los campos son requeridos";
    } 
    // Validar formato de email
    elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "El correo electrónico no es válido";
    }
    // Validar que las contraseñas coincidan
    elseif ($clave !== $confirmar) {
        $error = "Las contraseñas no coinciden";
    }
    // Validar longitud mínima de contraseña
    elseif (strlen($clave) < 4) {
        $error = "La contraseña debe tener al menos 4 caracteres";
    }
    else {
        // Verificar si el usuario ya existe
        $usuarios_existentes = [];
        if (file_exists('usuarios.txt')) {
            $lineas = file('usuarios.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lineas as $linea) {
                $datos = explode('|', $linea);
                if (count($datos) >= 2) {
                    $usuarios_existentes[$datos[1]] = true;
                }
            }
        }

        if (isset($usuarios_existentes[$usuario])) {
            $error = "El usuario ya existe, elige otro nombre";
        } else {
            // Guardar usuario en archivo
            $registro = "$usuario|$usuario|$clave\n";
            if (file_put_contents('usuarios.txt', $registro, FILE_APPEND)) {
                $success = "¡Registro exitoso! Redirigiendo a login...";
                header("Refresh: 2; URL=login.php");
            } else {
                $error = "Error al guardar los datos, intenta de nuevo";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Sistema de Ventas</title>
    <link href="bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .registro-container {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
            color: white;
            border: none;
            padding: 30px 20px;
        }
        .card-header h3 {
            margin: 0;
            font-weight: 700;
            font-size: 28px;
        }
        .card-body {
            padding: 40px;
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #f5576c;
            box-shadow: 0 0 0 0.2rem rgba(245, 87, 108, 0.25);
        }
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .btn-success {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
            width: 100%;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 87, 108, 0.4);
            color: white;
        }
        .link-text {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }
        .link-text a {
            color: #f5576c;
            text-decoration: none;
            font-weight: 600;
        }
        .link-text a:hover {
            text-decoration: underline;
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
    </style>
</head>
<body>

<div class="registro-container">
    <div class="card">
        <div class="card-header">
            <h3>Crear Cuenta</h3>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>¡Éxito!</strong> <?php echo htmlspecialchars($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="usuario" class="form-label">Nombre de Usuario</label>
                    <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Elige un nombre de usuario" value="<?php echo htmlspecialchars($_POST['usuario'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">Correo Electrónico</label>
                    <input type="email" class="form-control" id="correo" name="correo" placeholder="tu@ejemplo.com" value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="clave" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="clave" name="clave" placeholder="Mínimo 4 caracteres" required>
                </div>

                <div class="mb-4">
                    <label for="confirmar" class="form-label">Confirmar Contraseña</label>
                    <input type="password" class="form-control" id="confirmar" name="confirmar" placeholder="Repite tu contraseña" required>
                </div>

                <button type="submit" class="btn btn-success">Registrarse</button>
            </form>

            <div class="link-text">
                ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
            </div>
        </div>
    </div>
</div>

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
