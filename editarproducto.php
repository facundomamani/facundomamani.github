<?php
session_start();
include"funciones.php";
$id ="";
$nombre="";
$precio="";
$stock="";


if (isset($_GET['id'])) {
	include "config.php";

	$consulta=mysqli_query($conexion, "SELECT * FROM productos
		WHERE idproducto=".$_GET['id']);

	$nfila = mysqli_num_rows($consulta);



	if ($nfila>0) {
		for ($i=0; $i <$nfila ; $i++) { 
			$fila=mysqli_fetch_array($consulta);
			$id=$fila['idproducto'];
			$nombre=$fila['nombreproducto'];
			$precio=$fila['precio'];
			$stock=$fila['stock'];
			
		}
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Modificar Productos</title>
	<?php css(); ?>
</head>
<body>
	<div class="container-fluit">
		<?php include "interfaz.php"; ?>
		<div class="col-9">
			<div class="row text-center mt-3">
				<div class="col-12">
					<h4>Modificar Producto</h4>
				</div>
			</div>
			<div class="row justify-content-center text-center mt-3">
				<div class="col-6">
					<form method="post" action="guardarmodificarproducto.php">
						<label class="form-label">ID</label>
						<input type="text" name="id" class="form-control" readonly value="<?php echo $id; ?>">

						<label class="form-label">Nombre Producto</label>
						<input type="text" name="nombreproducto" class="form-control" value="<?php echo $nombre; ?>">

						<label class="form-label">Precio Producto</label>
						<input type="number" step="0.01" min="0.01" name="precio" class="form-control"  value="<?php echo $precio; ?>">


						<label class="form-label">Stock Producto</label>
						<input type="text" name="stock" class="form-control"  value="<?php echo $stock; ?>">


						<input type="submit" name="enviar" value="Enviar" class="btn btn-warning mt-3">
					</form>
				</div>
			</div>
		</div>
	</div>



	<?php js(); ?>
	<script>
document.getElementById('formProducto').addEventListener('submit', function(e){
    const precio = parseFloat(this.precio.value);
    const stock = parseInt(this.stock.value);

    if(precio < 0.01){
        alert('El precio debe ser mayor o igual a 0.01 Bs.');
        e.preventDefault();
    }
    if(stock < 0){
        alert('El stock no puede ser negativo.');
        e.preventDefault();
    }
});
</script>

</body>
</html>