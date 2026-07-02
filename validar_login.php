<?php

session_start();

include("conexion.php");

$correo = trim($_POST['correo']);
$password = trim($_POST['password']);

$sql = "SELECT * FROM usuarios WHERE correo='$correo'";
$resultado = mysqli_query($conn,$sql);

if(mysqli_num_rows($resultado) == 1){

    $usuario = mysqli_fetch_assoc($resultado);

    if(password_verify($password, $usuario['password'])){

        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];  
        $_SESSION['correo'] = $usuario['correo'];
        $_SESSION['telefono'] = $usuario['telefono'];
        $_SESSION['fecha_nacimiento'] = $usuario['fecha_nacimiento'];
        $_SESSION['direccion'] = $usuario['direccion'];

        header("Location: dashboard.php");
        exit();

    }else{
        echo "Contraseña incorrecta";
    }

}else{
    echo "Usuario no encontrado";
}

?>