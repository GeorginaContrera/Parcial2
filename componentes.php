<?php
session_start();
// Bloque de seguridad: si no está autenticado, redirigir al login.php
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
  header("Location: login.php");
  exit;
}
include "conexion_mysql.php";

$usuario_actual = $_SESSION['usuario'];

// --- OBTENER INFORMACIÓN DEL USUARIO LOGUEADO ---
$user_res = $conexion->query("SELECT email FROM usuarios WHERE usuario = '$usuario_actual'");
$user_data = $user_res->fetch_assoc();
// Usamos el operador ternario para asegurar que si no hay email, se considere nulo.
$email_registrado = $user_data['email'] ?? null;
// Advertencia si el campo de email está vacío o nulo
$email_warning = (empty($email_registrado)) ? true : false;
// ------------------------------------------------


$modoConsulta = false;
$mensaje = '';

// CONSULTAR: por ID o Producto
if (isset($_POST['consultar'])) {
  $modoConsulta = true;
  $criterio = trim($_POST['criterio']);
  if (is_numeric($criterio)) {
    $res = $conexion->query("SELECT * FROM COMPONENTES WHERE idproducto = $criterio");
  } else {
    $res = $conexion->query("SELECT * FROM COMPONENTES WHERE producto LIKE '%$criterio%'");
  }

  if ($res->num_rows > 0) {
    $c = $res->fetch_assoc();
  } else {
    $mensaje = "❌ No se encontró ningún componente con ese criterio.";
  }
}

// AGREGAR
if (isset($_POST['agregar'])) {
  $p = $_POST['producto'];
  $d = $_POST['descripcionproducto'];
  $e = $_POST['estado'];
  $conexion->query("INSERT INTO COMPONENTES (producto, descripcionproducto, estado) VALUES ('$p','$d',$e)");
  header("Location: componentes.php");
  exit;
}

// EDITAR
if (isset($_GET['editar'])) {
  $id = $_GET['editar'];
  $res = $conexion->query("SELECT * FROM COMPONENTES WHERE idproducto = $id");
  $c = $res->fetch_assoc();
}

// MODIFICAR
if (isset($_POST['modificar'])) {
  $id = $_POST['idproducto'];
  $p = $_POST['producto'];
  $d = $_POST['descripcionproducto'];
  $e = $_POST['estado'];
  $conexion->query("UPDATE COMPONENTES SET producto='$p', descripcionproducto='$d', estado=$e WHERE idproducto = $id");
  header("Location: componentes.php");
  exit;
}


// BORRAR
if (isset($_GET['eliminar'])) {
  $id = $_GET['eliminar'];
  $conexion->query("UPDATE COMPONENTES SET estado = 0 WHERE idproducto = $id");
  header("Location: componentes.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>ABM Componentes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background-color: rgb(148, 223, 171);
      color: black;
    }

    h1 {
      color: black;
    }

    footer {
      color: #0077b6;
    }

    form input {
      margin: 5px;
      padding: 5px;
    }
  </style>
</head>

<body class="container mt-4">

  <div class="d-flex justify-content-between align-items-center mb-4 p-2 bg-light border rounded">
    <div>
      <i class="bi bi-person-circle"></i> Sesión iniciada como: <strong><?= $usuario_actual ?></strong>
      <a href="perfil.php" class="btn btn-sm btn-outline-secondary ms-3">
        <i class="bi bi-gear-fill"></i> Gestionar Perfil
      </a>
    </div>
    <a href="cerrar_sesion.php" class="btn btn-sm btn-danger">
      <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
    </a>
  </div>

  <?php if ($email_warning): ?>
    <div class="alert alert-warning text-center">
      ⚠️ ¡ATENCIÓN! No ha registrado un correo electrónico. Este es **necesario para recuperar su cuenta** en caso de olvidar la contraseña.
      <a href="perfil.php" class="alert-link">Haga clic aquí para agregarlo.</a>
    </div>
  <?php endif; ?>

  <h1>Gestión de Componentes</h1>

  <form method="POST" class="mb-3">
    <div class="row g-2">
      <div class="col-md-8">
        <input type="text" name="criterio" class="form-control" placeholder="Buscar por ID o Producto" required>
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" name="consultar" class="btn btn-info">Consultar</button>
      </div>
      <div class="col-md-2 d-grid">
        <a href="./" class="btn btn-secondary">Volver al inicio</a>
      </div>
    </div>
  </form>

  <?php if ($mensaje): ?>
    <div class="alert alert-warning"><?= $mensaje ?></div>
  <?php endif; ?>

  <form method="POST" class="row g-3 mb-4">
    <?php if (isset($c)): ?>
      <input type="hidden" name="idproducto" value="<?= $c['idproducto'] ?>">
    <?php endif; ?>

    <div class="col-md-4">
      <input class="form-control" name="producto" placeholder="Producto" required
        value="<?= $c['producto'] ?? '' ?>">
    </div>
    <div class="col-md-4">
      <input class="form-control" name="descripcionproducto" placeholder="Descripción" required
        value="<?= $c['descripcionproducto'] ?? '' ?>">
    </div>
    <div class="col-md-2">
      <select class="form-select" name="estado">
        <option value="1" <?= isset($c) && $c['estado'] == 1 ? 'selected' : '' ?>>Activo</option>
        <option value="0" <?= isset($c) && $c['estado'] == 0 ? 'selected' : '' ?>>Inactivo</option>
      </select>
    </div>
    <div class="col-md-2 d-grid gap-2">
      <?php if (isset($c)): ?>
        <button type="submit" name="modificar" class="btn btn-primary">Modificar</button>
        <a href="componentes.php" class="btn btn-secondary">Cancelar</a>
      <?php else: ?>
        <button type="submit" name="agregar" class="btn btn-success">Agregar</button>
      <?php endif; ?>
    </div>
  </form>

  <table class="table table-bordered">
    <tr>
      <th>ID</th>
      <th>Producto</th>
      <th>Descripción</th>
      <th>Estado</th>
      <th>Acciones</th>
    </tr>
    <?php
    $resultado = $conexion->query("SELECT * FROM COMPONENTES WHERE estado = 1");
    while ($f = $resultado->fetch_assoc()):
    ?>
      <tr>
        <td><?= $f['idproducto'] ?></td>
        <td><?= $f['producto'] ?></td>
        <td><?= $f['descripcionproducto'] ?></td>
        <td><?= $f['estado'] ? 'Activo' : 'Inactivo' ?></td>
        <td>
          <a href="?editar=<?= $f['idproducto'] ?>" class="btn btn-sm btn-warning">Modificar</a>
          <a href="?eliminar=<?= $f['idproducto'] ?>" class="btn btn-sm btn-danger"
            onclick="return confirm('Borrar registro?')">Borrar</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

  <footer class="mt-5 text-center">
    <hr>
    <p>Empresa: <a href="http://www.seguroinformatico.com" target="_blank">www.seguroinformatico.com</a>
      | Contacto: <a href="mailto:soporte@servicios.com">soporte@servicios.com</a>
    </p>
  </footer>
</body>

</html>