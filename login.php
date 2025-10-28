<?php
// Incluir la conexión a la base de datos
include "conexion_mysql.php";
session_start(); // Iniciar la sesión al principio del archivo

$error_msg = ''; // Variable para almacenar mensajes de error

// Lógica de procesamiento del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $usuario_ingresado = $conexion->real_escape_string($_POST['usuario']);
    $password_ingresada = $_POST['password'];

    // Consulta para buscar el usuario
    // NOTA: Usamos una consulta preparada más adelante para mayor seguridad, pero para el ejemplo simple:
    $sql = "SELECT password FROM usuarios WHERE usuario = '$usuario_ingresado'";
    $res = $conexion->query($sql);

    if ($res->num_rows == 1) {
        $usuario_db = $res->fetch_assoc();
        $hash_almacenado = $usuario_db['password'];

        // Verificar la contraseña con el hash
        if (password_verify($password_ingresada, $hash_almacenado)) {
            // Éxito en el login: establecer variable de sesión y redirigir
            $_SESSION['autenticado'] = true;
            $_SESSION['usuario'] = $usuario_ingresado;
            header("Location: componentes.php"); // Redirigir a la página protegida
            exit;
        } else {
            // Contraseña incorrecta
            $error_msg = "❌ Contraseña incorrecta.";
        }
    } else {
        // Usuario no encontrado
        $error_msg = "❌ Usuario no existe.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-card { padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 100%; max-width: 400px; background-color: white; }
    </style>
</head>
<body>
<div class="login-card">
    <h3 class="text-center mb-4">Acceso a Componentes</h3>
    
    <?php if ($error_msg): ?>
        <div class="alert alert-danger" role="alert">
            <?= $error_msg ?>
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
            <button type="submit" name="login" class="btn btn-primary w-100">Iniciar Sesión</button>
         </form>
        <div class="text-center mt-3">
            <a href="registro.php" class="btn btn-sm btn-outline-secondary w-100 mb-2">Crear nueva cuenta</a>
            <a href="recuperar.php" class="btn btn-sm btn-link mb-2">¿Olvidó su contraseña/usuario?</a>
            <a href="index.php">Volver a Inicio</a>
        </div>
    </div>
</div>
</body>
</html>