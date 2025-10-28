<?php
include "conexion_mysql.php";

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar'])) {
    // 1. Limpiar y capturar datos
    $usuario = $conexion->real_escape_string(trim($_POST['usuario']));
    $password = $_POST['password'];
    $email = $conexion->real_escape_string(trim($_POST['email']));

    // 2. Crear el HASH seguro de la contraseña
    // La función password_hash() crea un hash que solo password_verify() puede comprobar.
    $hash_password = password_hash($password, PASSWORD_DEFAULT);

    // 3. Verificar si el usuario ya existe
    $check_sql = "SELECT id FROM usuarios WHERE usuario = '$usuario'";
    $check_res = $conexion->query($check_sql);

    if ($check_res->num_rows > 0) {
        $mensaje = "❌ El nombre de usuario ya está en uso.";
    } else {
        // 4. Insertar el nuevo usuario
        $insert_sql = "INSERT INTO usuarios (usuario, password, email) VALUES ('$usuario', '$hash_password', '$email')";
        
        if ($conexion->query($insert_sql) === TRUE) {
            $mensaje = "✅ ¡Registro exitoso! Ya puedes iniciar sesión.";
            //Advertencia si el email es vacío
            if (empty($email)) {
            $mensaje .= " ⚠️ **ADVERTENCIA:** No se registró un correo. Este es **necesario para la recuperación de cuenta.**";
    }
        } else {
            $mensaje = "❌ Error al registrar: " . $conexion->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .registro-card { padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 100%; max-width: 450px; background-color: white; }
    </style>
</head>
<body>
<div class="registro-card">
    <h3 class="text-center mb-4">Crear Nueva Cuenta</h3>
    
    <?php if ($mensaje): ?>
        <div class="alert <?= strpos($mensaje, '❌') !== false ? 'alert-danger' : 'alert-success' ?>">
            <?= $mensaje ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="usuario" class="form-label"><i class="bi bi-person-fill"></i> Usuario</label>
            <input type="text" class="form-control" id="usuario" name="usuario" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label"><i class="bi bi-lock-fill"></i> Contraseña</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label"><i class="bi bi-envelope-fill"></i> Email (Opcional)</label>
            <input type="email" class="form-control" id="email" name="email">
        </div>
        <button type="submit" name="registrar" class="btn btn-success w-100">Registrar Cuenta</button>
    </form>
    <div class="text-center mt-3">
        <a href="login.php">Volver a Iniciar Sesión</a>
    </div>
</div>
</body>
</html>