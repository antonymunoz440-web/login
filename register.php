<?php
session_start();

if(isset($_SESSION['mensaje'])){
    echo "<p style='color:green'>" . $_SESSION['mensaje'] . "</p>";
    unset($_SESSION['mensaje']);
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<?php

if(isset($_SESSION['error'])){
    echo "<div class='alert alert-danger' style='color:red'>" . $_SESSION['error'] . "</div>";

    unset($_SESSION['error']);
}

?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4">Registro de Usuario</h2>

                    <form action="validar_register.php" method="POST" novalidate>

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" value="<?php echo isset($_SESSION['nombre']) ? $_SESSION['nombre'] : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo</label>
                            <input type="email" class="form-control" id="correo" name="correo" placeholder="Correo" required value="<?php echo isset($_SESSION['correo']) ? $_SESSION['correo'] : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo isset($_SESSION['fecha_nacimiento']) ? $_SESSION['fecha_nacimiento'] : ''; ?>"> required>
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">Número de teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Ej: 3001234567" value="<?php echo isset($_SESSION['telefono']) ? $_SESSION['telefono'] : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Dirección" value="<?php echo isset($_SESSION['direccion']) ? $_SESSION['direccion'] : ''; ?>"> 
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="confirmar" name="confirmar" placeholder="Confirmar contraseña" required>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Registrarse</button>
                        </div>

                    </form>
                    <?php
unset($_SESSION['nombre']);
unset($_SESSION['correo']);
unset($_SESSION['fecha_nacimiento']);
unset($_SESSION['telefono']);
unset($_SESSION['direccion']);
unset($_SESSION['error']);
?>

                    <p class="text-center mt-3 mb-0">
                        <a href="login.php">Iniciar sesión</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- <script src="js/validar_register.js"></script> -->
</body>
</html>