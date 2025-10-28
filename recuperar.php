<?php
include "conexion_mysql.php";
$mensaje = '';
$usuario_encontrado = null;

// Lógica de búsqueda por email
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['buscar_email'])) {
    $email_buscado = $conexion->real_escape_string(trim($_POST['email']));
    
    // Buscar usuario con ese email
    $res = $conexion->query("SELECT usuario FROM usuarios WHERE email = '$email_buscado'");

    if ($res->num_rows == 1) {
        $data = $res->fetch_assoc();
        $usuario_encontrado = $data['usuario'];
        $mensaje = "✅ ¡Usuario encontrado! Su nombre de usuario es: **" . htmlspecialchars($usuario_encontrado) . "**";
        $mensaje .= "<br>Puede establecer una nueva contraseña a continuación:";
    } else {
        $mensaje = "❌ Correo electrónico no encontrado en nuestra base de datos.";
    }
}

// Lógica de restablecimiento de contraseña
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['restablecer_password'])) {
    $usuario = $_POST['usuario_restablecer'];
    $nueva_password = $_POST['nueva_password'];

    // Crear nuevo hash
    $new_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
    
    // Actualizar la contraseña
    $conexion->query("UPDATE usuarios SET password = '$new_hash' WHERE usuario = '$usuario'");
    $mensaje = "✅ Contraseña restablecida con éxito para el usuario **" . htmlspecialchars($usuario) . "**. Vuelva a la página de inicio de sesión.";
    $usuario_encontrado = null; // Reiniciar el formulario
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Cuenta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 100%; max-width: 400px; background-color: white; }
    </style>
</head>
<body>
<div class="card">
    <h3 class="text-center mb-4">Recuperar Cuenta</h3>
    <a href="login.php" class="btn btn-sm btn-outline-secondary mb-3">Volver al Login</a>
    <hr>

    <?php if ($mensaje): ?>
        <div class="alert <?= strpos($mensaje, '❌') !== false ? 'alert-danger' : 'alert-info' ?>">
            <?= $mensaje ?>
        </div>
    <?php endif; ?>

    <?php if (!$usuario_encontrado): ?>
        <p>Ingrese su correo electrónico para encontrar su cuenta.</p>
        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            <button type="submit" name="buscar_email" class="btn btn-primary w-100">Buscar Cuenta</button>
        </form>
    <?php else: ?>
        <p>Establezca una nueva contraseña para **<?= htmlspecialchars($usuario_encontrado) ?>**.</p>
        <form method="POST">
            <input type="hidden" name="usuario_restablecer" value="<?= htmlspecialchars($usuario_encontrado) ?>">
            <div class="mb-3">
                <label for="nueva_password" class="form-label">Nueva Contraseña</label>
                <input type="password" class="form-control" name="nueva_password" required>
            </div>
            <button type="submit" name="restablecer_password" class="btn btn-warning w-100">Restablecer Contraseña</button>
        </form>
    <?php endif; ?>

</div>
</body>
</html>