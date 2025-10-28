<?php
session_start(); // Paso 1: Inicializar la sesión
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #cceeff;
            color: black;
        }

        h1,
        p {
            text-align: center;
        }

        .btn-violeta {
            background-color: #8e44ad;
            color: white;
        }

        .btn-violeta:hover {
            background-color: #732d91;
            color: white;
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
    <h1>Bienvenidos a Seguro Informático</h1>
    <p>Tu sitio web de confianza para llegar a tus metas.</p>

    <div class="text-center mt-3">
        <?php if (isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true): ?>
            <a href="componentes.php" class="btn btn-violeta btn-lg">
                <i class="bi bi-gear-fill"></i> Gestionar Componentes
            </a>
        <?php else: ?>
            <a href="login.php" class="btn btn-violeta btn-lg">
                <i class="bi bi-person-fill"></i> Acceder
            </a>
        <?php endif; ?>
    </div>

    <div id="demo" class="carousel slide mt-4" data-bs-ride="carousel">

        <div class="carousel-indicators">
            <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="2" aria-current="true" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="imagenes/compu.jpeg" class="d-block w-100" alt="compu">
                <div class="carousel-caption d-none d-md-block">
                    <h3>INICIA TU CARRERA</h3>
                </div>
            </div>
            <div class="carousel-item">
                <img src="imagenes/dedo.jpeg" class="d-block w-100" alt="dedo">
                <div class="carousel-caption d-none d-md-block">
                    <h3>MEJORA TU SEGURIDAD</h3>
                </div>
            </div>
            <div class="carousel-item">
                <img src="imagenes/candadofoto.jpeg" class="d-block w-100" alt="candado">
                <div class="carousel-caption d-none d-md-block">
                    <h3>SEGURIDAD DE PRIMERA LINEA</h3>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>

    </div>

    <footer class="mt-5 text-center">
        <hr>
        <p>Empresa: <a href="http://www.seguroinformatico.com">www.seguroinformatico.com</a> | Contacto: <a href="mailto:soporte@servicios.com">soporte@servicios.com</a></p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>