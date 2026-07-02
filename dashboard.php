<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4">Bienvenid@, <?php echo htmlspecialchars($_SESSION['nombre']); ?></h2>

                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item">
                            <strong>Correo:</strong> <?php echo htmlspecialchars($_SESSION['correo']); ?>
                        </li>
                        <li class="list-group-item">
                            <strong>Teléfono:</strong> <?php echo htmlspecialchars($_SESSION['telefono']); ?>
                        </li>
                        <li class="list-group-item">
                            <strong>Fecha de nacimiento:</strong> <?php echo htmlspecialchars($_SESSION['fecha_nacimiento']); ?>
                        </li>
                        <li class="list-group-item">
                            <strong>Dirección:</strong> <?php echo htmlspecialchars($_SESSION['direccion']); ?>
                        </li>
                    </ul>

                    <div class="d-grid">
                        <a href="logout.php" class="btn btn-outline-danger">Cerrar sesión</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>