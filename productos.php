<?php
session_start();
//echo $_SESSION['nombreusuario'];
include "funciones.php";

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Usuarios</title>

	<?php css(); ?>
</head>
<body>
	<div class="container-fluit">
		<?php include "interfaz.php" ?>

		
			<div class="col-12">
				<?php include "mostrarproductos.php" ?>
			</div>
		</div>
	</div>
	
<?php js(); ?>


</body>
</html>