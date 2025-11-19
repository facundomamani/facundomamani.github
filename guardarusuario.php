<?php
if (isset($_POST['usuario']) && isset($_POST['password']) && isset($_POST['nombre']) && isset($_POST['telefono']) ) {
	include "config.php";

	$consulta=mysqli_query($conexion, "INSERT INTO usuarios (usuario,password,nombreusuario,telefono) VALUES
		('".$_POST['usuario']."','".$_POST['password']."','".$_POST['nombre']."','".$_POST['telefono']."' )");

		if ($consulta) {
			header("Location:usuarios.php");
		}
		else{
			echo "Error en el registro";
		}
}
?>