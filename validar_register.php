<?php
session_start();
include("conexion.php");

$nombre = trim($_POST['nombre']);
$correo = trim($_POST['correo']);
$fecha_nacimiento= trim($_POST['fecha_nacimiento']);
$telefono = trim($_POST['telefono']);
$direccion = trim($_POST['direccion']);
$password = trim($_POST['password']);

if(empty($nombre) || empty($correo) || empty($password) || empty($fecha_nacimiento) || empty($telefono) || empty($direccion)){
    $_SESSION['error'] = "Todos los campos son obligatorios";
    $_SESSION['nombre'] = $nombre;
    $_SESSION['correo'] = $correo;
    $_SESSION['fecha_nacimiento'] = $fecha_nacimiento;
    $_SESSION['telefono'] = $telefono;
    $_SESSION['direccion'] = $direccion;

    header("Location: register.php");
    exit();
}
if(strlen($nombre) < 3){
    die("El nombre debe tener mínimo 3 caracteres");
}
if(strlen($password) < 8){
    die("La contraseña debe tener mínimo 8 caracteres");
}
if($password != $_POST['confirmar']){
    die("Las contraseñas no coinciden");
}

$consulta = "SELECT * FROM usuarios WHERE correo='$correo'";
$resultado = mysqli_query($conn,$consulta);

if(mysqli_num_rows($resultado) > 0){
    die("El correo ya está registrado");
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios(nombre,correo,fecha_nacimiento,telefono,direccion,password)
        VALUES('$nombre','$correo','$fecha_nacimiento','$telefono','$direccion','$passwordHash')";

if(mysqli_query($conn, $sql)){

    $_SESSION['mensaje'] = "Usuario registrado correctamente";

    header("Location: register.php");
    exit();

}else{

    $_SESSION['error'] = "Error al registrar: " . mysqli_error($conn);

    header("Location: register.php");
    exit();

}

?>