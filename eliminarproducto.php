<?php
if (isset($_GET['id'])) {
	include "config.php";

	$id=mysqli_real_escape_string($conexion, $_GET['id']);

	$consulta=mysqli_query($conexion, "DELETE FROM productos WHERE idproducto ='$id'");

	if ($consulta) {
		header("Location:productos.php");
	}
	else{
		echo "Error al eliminar el dato";
	}
}
?>