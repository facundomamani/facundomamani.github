<?php
session_start();
include "config.php";

// Platos principales
$platos = [
    ['nombreproducto'=>'Pollo Broaster', 'precio'=>25, 'imagen'=>'img/img1.jpg'],
    ['nombreproducto'=>'Pipoca de pollo', 'precio'=>18, 'imagen'=>'img/img2.jpg'],
    ['nombreproducto'=>'Salchipollo', 'precio'=>20, 'imagen'=>'img/img3.jpg']
];

// Bebidas
$bebidas = [
    ['nombreproducto'=>'Fanta', 'precio'=>20, 'imagen'=>'img/ju1.jpg'],
    ['nombreproducto'=>'Coca-Cola', 'precio'=>20, 'imagen'=>'img/co3.jpg'],
    ['nombreproducto'=>'Sprite', 'precio'=>15, 'imagen'=>'img/co2.jpg']
];

// Carrusel de promociones
$promos = [
    ['titulo'=>'Combo Pollo Broaster + Bebida', 'descripcion'=>'¡Disfruta nuestro combo más vendido!', 'imagen'=>'img/f2.jpeg'],
    ['titulo'=>'Salchipollo Especial', 'descripcion'=>'Sabor único y delicioso', 'imagen'=>'img/img2.jpg'],
    ['titulo'=>'Bebidas Refrescantes', 'descripcion'=>'Coca, Fanta, Sprite y más', 'imagen'=>'img/img4.jpg']
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Don Pollo - Restaurante Ultra Premium</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- AOS Animations -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

<!-- Slick Carousel -->
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* General */
body {
    font-family: 'Poppins', sans-serif;
    margin:0;
    color: #fff;
    background-color: #111;
}

/* Navbar */
.navbar { background-color: rgba(0,0,0,0.8); box-shadow: 0 2px 12px rgba(0,0,0,0.3); }
.navbar-brand { font-weight: 700; color: #ff7b00 !important; font-size: 1.8rem; }
.nav-link { color: #fff !important; font-weight: 600; margin-right: 15px; text-shadow: 1px 1px 3px rgba(0,0,0,0.7); }
.nav-link:hover { color: #ffdd33 !important; }
.btn-naranja { background-color: #ff7b00; color: #fff; border-radius: 30px; padding: 10px 25px; font-weight:600; box-shadow:0 5px 15px rgba(0,0,0,0.3); transition: all 0.3s ease; }
.btn-naranja:hover { background-color: #e46e00; transform: scale(1.05); }

/* Carrusel Profesional */
.hero-carousel {
    background-color: #111;
    padding: 60px 0;
    border-radius: 20px;
    max-width: 1000px;
    margin: 50px auto;
    box-shadow: 0 10px 30px rgba(0,0,0,0.6);
}

.hero-carousel .slide {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 40px;
    color: #fff;
    flex-wrap: wrap;
}

.hero-carousel .slide img {
    width: 400px;
    height: 250px;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
}

.hero-carousel .slide-text {
    max-width: 450px;
}

.hero-carousel .slide-text h2 {
    font-size: 2.2rem;
    font-weight: 700;
    color: #ffdd33;
}

.hero-carousel .slide-text p {
    font-size: 1.2rem;
    margin: 15px 0;
    color: #fff;
}

/* Secciones productos */
.productos-section { padding: 80px 0; background: rgba(0,0,0,0.55); border-radius: 25px; margin:50px auto; }
.productos-section h2 { font-weight:700; margin-bottom:50px; text-align:center; color:#ffdd99; text-shadow:2px 2px 5px rgba(0,0,0,0.7); }

/* Tarjetas de producto */
.card { border:none; border-radius:20px; box-shadow:0 5px 25px rgba(0,0,0,0.5); overflow:hidden; transition: transform 0.5s ease, box-shadow 0.5s ease; background: rgba(255,255,255,0.1); }
.card:hover { transform: translateY(-10px) scale(1.03); box-shadow:0 15px 35px rgba(0,0,0,0.6); }
.card img { height:220px; object-fit:cover; border-radius:20px; }
.card-title { font-size:1.3rem; font-weight:700; color:#fff; text-shadow:1px 1px 5px rgba(0,0,0,0.8); }
.card-text { font-size:1.1rem; font-weight:600; color:#ffeb99; text-shadow:1px 1px 4px rgba(0,0,0,0.7); }

/* Footer */
footer { background: rgba(0,0,0,0.8); text-align:center; padding:25px 0; color:#fff; margin-top:50px; border-top:2px solid #ff7b00; }

/* Animaciones AOS */
[data-aos="fly-right"] { transform: translateX(-150px); opacity:0; transition: all 1s ease-out; }
[data-aos="fly-right"].aos-animate { transform: translateX(0); opacity:1; }

/* Responsive Carrusel */
@media(max-width: 768px) {
    .hero-carousel .slide {
        flex-direction: column;
        gap: 20px;
    }
    .hero-carousel .slide img {
        width: 90%;
        height: 200px;
    }
    .hero-carousel .slide-text {
        max-width: 90%;
        text-align: center;
    }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
  <a class="navbar-brand" href="#">Don Pollo</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" href="inicio.php">Inicio</a></li>
      <li class="nav-item"><a class="nav-link" href="ventas.php">Ventas</a></li>
      <li class="nav-item"><a class="nav-link" href="productos.php">Productos</a></li>
      <li class="nav-item"><a class="nav-link" href="usuarios.php">Usuarios</a></li>
      <li class="nav-item"><a class="nav-link" href="reportes.php">Reportes</a></li>
      <li class="nav-item"><a class="btn btn-naranja" href="cerrarsesion.php">Cerrar Sesión</a></li>
    </ul>
  </div>
</div>
</nav>

<!-- Carrusel Promociones -->
<div class="hero-carousel">
<?php foreach($promos as $p): ?>
    <div class="slide" data-aos="fade-up">
        <img src="<?= $p['imagen'] ?>" alt="<?= $p['titulo']; ?>">
        <div class="slide-text">
            <h2><?= $p['titulo']; ?></h2>
            <p><?= $p['descripcion']; ?></p>
            <a href="ventas.php" class="btn btn-naranja">Ordenar Ahora</a>
        </div>
    </div>
<?php endforeach; ?>
</div>

<!-- Platos Populares -->
<section class="productos-section container" data-aos="fade-up">
  <h2>Platos Populares</h2>
  <div class="row justify-content-center">
    <?php foreach($platos as $p): ?>
    <div class="col-md-4 mb-4" data-aos="fly-right">
      <div class="card">
        <img src="<?= $p['imagen'] ?>" alt="<?= $p['nombreproducto']; ?>">
        <div class="card-body text-center">
          <h5 class="card-title"><?= $p['nombreproducto']; ?></h5>
          <p class="card-text">Bs <?= number_format($p['precio'],2); ?></p>
          <a href="ventas.php" class="btn btn-naranja">Ordenar</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Bebidas Populares -->
<section class="productos-section container" data-aos="fade-up">
  <h2>Bebidas Populares</h2>
  <div class="row justify-content-center">
    <?php foreach($bebidas as $b): ?>
    <div class="col-md-4 mb-4" data-aos="fly-right">
      <div class="card">
        <img src="<?= $b['imagen'] ?>" alt="<?= $b['nombreproducto']; ?>">
        <div class="card-body text-center">
          <h5 class="card-title"><?= $b['nombreproducto']; ?></h5>
          <p class="card-text">Bs <?= number_format($b['precio'],2); ?></p>
          <a href="ventas.php" class="btn btn-naranja">Ordenar</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Footer -->
<footer>
  © <?= date('Y'); ?> Don Pollo - Restaurante Ultra Premium | Av. Murillo #234 | Tel: 63718764
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script>
AOS.init({ duration:1200, once:true });

$('.hero-carousel').slick({
    dots:true,
    arrows:true,
    autoplay:true,
    autoplaySpeed:4000,
    fade:false,
    cssEase:'ease-in-out',
    adaptiveHeight:true
});
</script>
</body>
</html>
