<?php
session_start();
include "config.php";

$mensaje = "";

// Procesar registro
if (isset($_POST['registrar'])) {
    $nombreusuario = trim($_POST['nombreusuario']);
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    $confpassword = trim($_POST['confpassword']);
    $telefono = trim($_POST['telefono']);
    $rol = trim($_POST['rol']); // 'admin' o 'cajero'

    if ($password !== $confpassword) {
        $mensaje = "<p class='alert alert-danger text-center'>Las contraseñas no coinciden</p>";
    } else {
        $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $mensaje = "<p class='alert alert-warning text-center'>El usuario ya existe</p>";
        } else {
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt_insert = $conexion->prepare("INSERT INTO usuarios (nombreusuario, usuario, password, telefono, rol) VALUES (?, ?, ?, ?, ?)");
            $stmt_insert->bind_param("sssss", $nombreusuario, $usuario, $pass_hash, $telefono, $rol);

            if($stmt_insert->execute()){
                $mensaje = "<p class='alert alert-success text-center'>Usuario registrado correctamente</p>";
            } else {
                $mensaje = "<p class='alert alert-danger text-center'>Error al registrar usuario</p>";
            }

            $stmt_insert->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrar Usuario - Don Pollo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #FFA726, #FFCC80);
    font-family: 'Poppins', sans-serif;
}

.card-register {
    background: #fff;
    padding: 30px 25px;
    border-radius: 15px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
}

.card-register h1 {
    color: #FF8F00;
    margin-bottom: 15px;
    font-weight: 700;
}

.bi-person-plus-fill {
    font-size: 50px;
    color: #FF8F00;
    margin-bottom: 15px;
}

.form-control {
    border-radius: 8px;
    border: 1px solid #FFB74D;
    padding: 10px 12px;
    margin-bottom: 15px;
}

.form-control:focus {
    border-color: #FF8F00;
    box-shadow: 0 0 8px rgba(255,143,0,0.5);
    background-color: #fff;
}

label {
    font-weight: 600;
    color: #FF8F00;
}

.btn-register {
    background: #FFD700;
    border: none;
    padding: 10px 0;
    border-radius: 8px;
    color: #000;
    font-weight: bold;
    font-size: 1rem;
    width: 100%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-register:hover {
    background: #FFC107;
    transform: scale(1.03);
    box-shadow: 0 5px 15px rgba(255,215,0,0.5);
}

.login-link {
    display: block;
    margin-top: 15px;
    text-align: center;
    color: #FF8F00;
    font-weight: 600;
    text-decoration: none;
}
.login-link:hover {
    text-decoration: underline;
}

.alert {
    font-weight: bold;
    border-radius: 8px;
    margin-bottom: 15px;
    padding: 8px 12px;
}
</style>
</head>
<body>

<div class="card-register">
    <h1>Registrar Usuario</h1>
    <i class="bi bi-person-plus-fill"></i>

    <?= $mensaje; ?>

    <form method="post" action="">
        <div class="text-start">
            <label for="nombreusuario">Nombre Completo</label>
            <input type="text" name="nombreusuario" id="nombreusuario" class="form-control" required>

            <label for="usuario">Usuario</label>
            <input type="text" name="usuario" id="usuario" class="form-control" required>

            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" class="form-control" required>

            <label for="confpassword">Confirmar Contraseña</label>
            <input type="password" name="confpassword" id="confpassword" class="form-control" required>

            <label for="telefono">Teléfono</label>
            <input type="text" name="telefono" id="telefono" class="form-control" required>

            <label for="rol">Rol</label>
            <select name="rol" id="rol" class="form-control" required>
                <option value="">Seleccionar rol</option>
                <option value="admin">Administrador</option>
                <option value="cajero">Cajero</option>
            </select>
        </div>

        <input type="submit" name="registrar" value="Registrar" class="btn-register mt-2">
    </form>

    <a href="index.php" class="login-link">¿Ya tienes cuenta? Inicia sesión aquí</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
