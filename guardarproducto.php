<?php
include "config.php";

if (isset($_POST['nombreproducto']) && isset($_POST['precio']) && isset($_POST['stock']) && isset($_POST['categoria'])) {

    $nombreproducto = trim($_POST['nombreproducto']);
    $precio = trim($_POST['precio']);
    $stock = trim($_POST['stock']);
    $categoria = trim($_POST['categoria']);

    if ($nombreproducto != "" && $precio != "" && $stock != "" && $categoria != "") {

        // Evitar inyección SQL
        $nombreproducto = mysqli_real_escape_string($conexion, $nombreproducto);
        $precio = mysqli_real_escape_string($conexion, $precio);
        $stock = mysqli_real_escape_string($conexion, $stock);
        $categoria = mysqli_real_escape_string($conexion, $categoria);

        $consulta = mysqli_query($conexion, 
            "INSERT INTO productos (nombreproducto, precio, stock, categoria) 
            VALUES ('$nombreproducto', '$precio', '$stock', '$categoria')"
        );

        if ($consulta) {
            // Redirigir al listado de productos
            header("Location: productos.php");
            exit();
        } else {
            echo "<h3>Error al registrar el producto: " . mysqli_error($conexion) . "</h3>";
        }

    } else {
        echo "<h3>Por favor completa todos los campos.</h3>";
    }

} else {
    echo "<h3>No se enviaron los datos correctamente.</h3>";
}
?>
