<?php
// interfaz.php
?>
<nav class="navbar navbar-expand-lg navbar-light shadow-sm py-3" style="background: linear-gradient(90deg, #FF8C00, #FFA500);">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-white" href="inicio.php">
      🍗 <span class="brand-text">Don Pollo</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav fw-semibold">
        <li class="nav-item"><a class="nav-link" href="inicio.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="ventas.php">Ventas</a></li>
        <li class="nav-item"><a class="nav-link" href="usuarios.php">Usuarios</a></li>
        <li class="nav-item"><a class="nav-link" href="productos.php">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="reportes.php">Reportes</a></li>
        <li class="nav-item"><a class="nav-link btn-logout" href="cerrarsesion.php">Cerrar Sesión</a></li>
      </ul>
    </div>
  </div>
</nav>

<style>
/* Fuente elegante y uniforme */
.navbar, .navbar .nav-link, .brand-text {
  font-family: 'Poppins', sans-serif;
}

/* Navbar sombra y transición */
.navbar {
  box-shadow: 0 6px 15px rgba(0,0,0,0.15);
  transition: all 0.4s ease;
}

/* Links estilo premium */
.navbar .nav-link {
  color: #fff;
  margin: 0 0.5rem;
  padding: 0.6rem 1.2rem;
  border-radius: 12px;
  transition: all 0.3s ease;
  position: relative;
  font-weight: 500;
}

/* Hover elegante */
.navbar .nav-link:hover {
  background-color: rgba(255,255,255,0.85);
  color: #FF6F00;
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 8px 20px rgba(0,0,0,0.25);
  text-decoration: none;
}

/* Botón cerrar sesión destacado */
.btn-logout {
  background-color: #fff;
  color: #FF6F00 !important;
  font-weight: 600;
  padding: 0.5rem 1.2rem;
  border-radius: 20px;
  transition: all 0.3s ease;
}

.btn-logout:hover {
  background-color: #FF6F00;
  color: #fff !important;
  transform: translateY(-2px) scale(1.05);
  box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}

/* Marca con sombra */
.navbar-brand {
  font-size: 1.8rem;
  text-shadow: 2px 2px 6px rgba(0,0,0,0.3);
  display: flex;
  align-items: center;
}

/* Toggle botón en móvil con efecto elegante */
.navbar-toggler {
  border: 1px solid rgba(255,255,255,0.8);
  transition: all 0.3s ease;
}

.navbar-toggler:hover {
  background-color: rgba(255,255,255,0.15);
  transform: scale(1.1);
}

.navbar-toggler-icon {
  background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba%28255,255,255,0.9%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
}

/* Responsive centrado de links en móvil */
@media (max-width: 991px) {
  .navbar-nav .nav-link {
    margin: 0.4rem 0;
    text-align: center;
    transition: all 0.3s ease;
  }
}
</style>
