<?php
include "conexion_mysql.php";
session_start();

// Bloque de seguridad
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header("Location: login.php");
    exit;
}

$usuario_actual = $_SESSION['usuario'];
$mensaje = '';

// --- 1. MODIFICAR CONTRASEÑA ---
if (isset($_POST['cambiar_password'])) {
    $current_pass = $_POST['current_pass'];
    $new_pass = $_POST['new_pass'];

    // 1. Verificar contraseña actual
    $res = $conexion->query("SELECT password FROM usuarios WHERE usuario = '$usuario_actual'");
    $user = $res->fetch_assoc();
    $hash_almacenado = $user['password'];

    if (password_verify($current_pass, $hash_almacenado)) {
        // 2. Crear nuevo hash y actualizar
        $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $conexion->query("UPDATE usuarios SET password = '$new_hash' WHERE usuario = '$usuario_actual'");
        $mensaje = "✅ Contraseña actualizada con éxito.";
    } else {
        $mensaje = "❌ Contraseña actual incorrecta.";
    }
}

// --- 2. MODIFICAR EMAIL ---
if (isset($_POST['cambiar_email'])) {
    $current_pass_email_input = $_POST['current_pass_email']; //  Variable renombrada para mayor claridad
    $new_email = $conexion->real_escape_string($_POST['new_email']);

    // 1. Verificar contraseña actual
    $res = $conexion->query("SELECT password FROM usuarios WHERE usuario = '$usuario_actual'");
    $user = $res->fetch_assoc();
    $hash_almacenado = $user['password'];

    // 2. Realizar la verificación de la contraseña usando el input del formulario de Email
    if (password_verify($current_pass_email_input, $hash_almacenado)) {
        // La contraseña es correcta, proceder a actualizar
        $conexion->query("UPDATE usuarios SET email = '$new_email' WHERE usuario = '$usuario_actual'");
        $mensaje = "✅ Correo electrónico actualizado con éxito.";
    } else {
        // La contraseña es incorrecta
        $mensaje = "❌ Contraseña actual incorrecta.";
    }
}

// Obtener email actual para mostrar en el formulario
$res_data = $conexion->query("SELECT email FROM usuarios WHERE usuario = '$usuario_actual'");
$user_data = $res_data->fetch_assoc();
$email_actual = $user_data['email'] ?? 'No registrado';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <a href="componentes.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Volver a Componentes</a>
    <h1><i class="bi bi-gear-fill"></i> Gestionar Perfil de <?= $usuario_actual ?></h1>
    <hr>

    <?php if ($mensaje): ?>
        <div class="alert <?= strpos($mensaje, '❌') !== false ? 'alert-danger' : 'alert-success' ?>"><?= $mensaje ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-key-fill"></i> Cambiar Contraseña
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="current_pass" class="form-label">Contraseña Actual</label>
                            <input type="password" class="form-control" name="current_pass" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_pass" class="form-label">Nueva Contraseña</label>
                            <input type="password" class="form-control" name="new_pass" required>
                        </div>
                        <button type="submit" name="cambiar_password" class="btn btn-primary">Actualizar Contraseña</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-envelope-fill"></i> Actualizar Email
                </div>
                <div class="card-body">
                    <p>Email actual: <strong><?= htmlspecialchars($email_actual) ?></strong></p>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="new_email" class="form-label">Nuevo Correo Electrónico</label>
                            <input type="email" class="form-control" name="new_email" value="<?= $email_actual == 'No registrado' ? '' : htmlspecialchars($email_actual) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="current_pass_email" class="form-label">Confirmar Contraseña Actual</label>
                            <input type="password" class="form-control" name="current_pass_email" required>
                        </div>
                        <button type="submit" name="cambiar_email" class="btn btn-success">Actualizar Email</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>