<?php
session_start();
include "config.php";

$ban = 0;

if(isset($_POST['enviar'])){
    if(!empty($_POST['nombreusuario']) && !empty($_POST['password'])){
        $usuario = $_POST['nombreusuario'];
        $pass = $_POST['password'];

        $res = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$pass'");
        if(mysqli_num_rows($res) > 0){
            $fila = mysqli_fetch_assoc($res);
            $_SESSION['nombreusuario'] = $fila['nombreusuario'];
            $_SESSION['rol'] = $fila['rol']; // Guardamos el rol

            // Redirigir según rol
            if($fila['rol'] == 'admin'){
                header("Location: inicio.php"); // Admin va a menú principal
            } else {
                header("Location: ventas.php"); // Cajero va directo a ventas
            }
            exit();
        } else {
            $ban = 1;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Don Pollo</title>

<!-- Bootstrap y fuentes -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
    margin:0;
    padding:0;
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    background: #111; /* fondo negro premium */
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}

/* Fondo animado tipo degradado sutil */
body::before {
    content:"";
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: linear-gradient(135deg, #1a1a1a, #222);
    z-index:-1;
    animation: bgMove 15s ease infinite;
}

@keyframes bgMove {
    0% { background-position: 0 0; }
    50% { background-position: 100% 100%; }
    100% { background-position: 0 0; }
}

/* Tarjeta login */
.login-box {
    background: rgba(20,20,20,0.9);
    padding: 40px 35px;
    border-radius: 25px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.6);
    width: 380px;
    text-align: center;
    backdrop-filter: blur(8px);
    animation: fadeIn 1.2s ease;
}

@keyframes fadeIn {
    from {opacity:0; transform: translateY(-20px);}
    to {opacity:1; transform: translateY(0);}
}

.login-box h1 {
    font-weight:700;
    color:#ff7b00;
    margin-bottom:10px;
    text-shadow:0 0 10px rgba(255,136,0,0.4);
}

.login-box p {
    color:#ccc;
    margin-bottom:30px;
    font-size:14px;
}

.form-control {
    border-radius:12px;
    border:2px solid #ff7b00;
    padding:12px;
    margin-bottom:20px;
    background-color: #fff; /* Blanco */
    color:#000; /* Texto negro */
    font-size: 14px;
}

.form-control:focus {
    border-color:#ff9800;
    box-shadow:0 0 10px rgba(255,152,0,0.5);
    background-color: #fff; /* Mantener blanco al hacer focus */
    color:#000;
}

.btn-login {
    background: linear-gradient(135deg, #ff7b00, #ffb300);
    color:#fff;
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:600;
    font-size:1.1rem;
    width:100%;
    transition:0.3s;
    box-shadow:0 6px 20px rgba(255,140,0,0.4);
}

.btn-login:hover {
    transform: scale(1.05);
    box-shadow:0 10px 25px rgba(255,136,0,0.5);
    background: linear-gradient(135deg, #ffb300, #ff7b00);
}

.login-icon {
    font-size:60px;
    color:#ff7b00;
    margin-bottom:15px;
    text-shadow:0 0 10px rgba(255,140,0,0.5);
}

.alert {
    border-radius:10px;
    font-weight:bold;
}

.register-link {
    color:#ff7b00;
    font-weight:600;
    text-decoration:none;
}

.register-link:hover {
    text-decoration:underline;
    color:#e66b00;
}

footer {
    position: absolute;
    bottom:15px;
    width:100%;
    text-align:center;
    color:#888;
    font-size:0.9rem;
}
</style>
</head>
<body>

<div class="login-box">
    <i class="bi bi-egg-fried login-icon"></i>
    <h1>Don Pollo</h1>
    <p>Inicia sesión para continuar</p>

    <?php if ($ban == 1): ?>
      <div class="alert alert-danger">Usuario o contraseña incorrectos</div>
    <?php endif; ?>

    <form method="post" action="">
        <input type="text" name="nombreusuario" class="form-control" placeholder="Usuario" required>
        <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
        <button type="submit" name="enviar" class="btn-login">Entrar</button>
    </form>

    <p class="mt-3">¿No tienes cuenta? <a href="registrarusuario.php" class="register-link">Regístrate aquí</a></p>
</div>

<footer>© 2025 Don Pollo | Sistema de Ventas</footer>

</body>
</html>
