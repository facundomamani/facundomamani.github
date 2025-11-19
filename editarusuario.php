<?php
session_start();
include "funciones.php";

$id = "";
$usuario = "";
$password = "";
$nombreusuario = "";
$telefono = "";
$rol = "";

if (isset($_GET['id'])) {
    include "config.php";

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE idusuario = ?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();
        $id = $fila['idusuario'];
        $usuario = $fila['usuario'];
        $password = $fila['password'];
        $nombreusuario = $fila['nombreusuario'];
        $telefono = $fila['telefono'];
        $rol = $fila['rol'];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modificar Usuario</title>
    <?php css(); ?>
</head>
<body>
    <div class="container-fluid">
        <?php include "interfaz.php"; ?>

        <div class="col-9">
            <div class="row text-center mt-3">
                <div class="col-12">
                    <h4>Modificar Usuario</h4>
                </div>
            </div>

            <div class="row justify-content-center text-center mt-3">
                <div class="col-6">
                    <form method="post" action="guardarmodificarusuario.php">
                        <label class="form-label">ID</label>
                        <input type="text" name="id" class="form-control" readonly value="<?= $id ?>">

                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control" value="<?= htmlspecialchars($usuario) ?>">

                        <label class="form-label">Contraseña</label>
                        <input type="text" name="password" class="form-control" value="<?= htmlspecialchars($password) ?>">

                        <label class="form-label">Nombre Completo</label>
                        <input type="text" name="nombreusuario" class="form-control" value="<?= htmlspecialchars($nombreusuario) ?>">

                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($telefono) ?>">

                        <label class="form-label">Rol</label>
                        <select name="rol" class="form-select">
                            <option value="admin" <?= ($rol === "admin") ? "selected" : "" ?>>Administrador</option>
                            <option value="cajero" <?= ($rol === "cajero") ? "selected" : "" ?>>Cajero</option>
                        </select>

                        <input type="submit" name="enviar" value="Guardar Cambios" class="btn btn-warning mt-3">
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
