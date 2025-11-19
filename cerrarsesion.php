<?php
session_start();

// Destruye toda la sesión
$_SESSION = array();
session_destroy();

// Evita cache del navegador
header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Redirige al login
header("Location: index.php");
exit();
