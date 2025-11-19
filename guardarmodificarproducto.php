<?php
if (isset($_POST['id']) && isset($_POST['nombreproducto']) && isset($_POST['precio']) && isset($_POST['stock'])) {
	include "config.php";

	$consulta=mysqli_query($conexion, "UPDATE productos SET nombreproducto='".$_POST['nombreproducto']."',precio='".$_POST['precio']."',stock='".$_POST['stock']."'WHERE idproducto=".$_POST['id']);

	if ($consulta) {
		header("Location:productos.php");

	}
	else{
		echo "Error en modificar los datos";
	}
}
?>
