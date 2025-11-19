<?php
if (isset($_POST['id'], $_POST['usuario'], $_POST['password'], $_POST['nombreusuario'], $_POST['telefono'], $_POST['rol'])) {
    include "config.php";

    $id = mysqli_real_escape_string($conexion, $_POST['id']);
    $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $password = mysqli_real_escape_string($conexion, $_POST['password']);
    $nombreusuario = mysqli_real_escape_string($conexion, $_POST['nombreusuario']);
    $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $rol = mysqli_real_escape_string($conexion, $_POST['rol']);

    $consulta = mysqli_query($conexion, "
        UPDATE usuarios 
        SET usuario='$usuario',
            password='$password',
            nombreusuario='$nombreusuario',
            telefono='$telefono',
            rol='$rol'
        WHERE idusuario='$id'
    ");

    if ($consulta) {
        header("Location: usuarios.php");
        exit();
    } else {
        echo "Error en modificar los datos: " . mysqli_error($conexion);
    }
}
?>
