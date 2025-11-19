<?php
// funciones.php - Ultra Premium, compacto y elegante

function css() { ?>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    /* Fuente global */
    body { font-family: 'Poppins', sans-serif; background: #f9f9f9; margin:0; }

    /* Botones premium */
    .btn-gradient-warning {
        background: linear-gradient(90deg, #FFA726, #FF8F00);
        color:#fff; font-weight:bold;
        transition: all 0.3s ease;
    }
    .btn-gradient-warning:hover {
        transform: scale(1.05); box-shadow:0 6px 15px rgba(0,0,0,0.2);
    }
    .btn-gradient-danger {
        background: linear-gradient(90deg, #EF5350, #E53935);
        color:#fff; font-weight:bold;
        transition: all 0.3s ease;
    }
    .btn-gradient-danger:hover {
        transform: scale(1.05); box-shadow:0 6px 15px rgba(0,0,0,0.2);
    }

    /* Tablas ultra premium */
    .table-ultra {
        border-radius: 12px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1);
    }
    .table-ultra thead {
        background: linear-gradient(90deg,#FFB74D,#FF8F00); color:#fff;
    }
    .table-ultra tbody tr:hover {
        background: rgba(255,183,77,0.2); transform:scale(1.01); transition: all 0.2s ease;
    }

    /* Inputs de búsqueda */
    .form-control {
        border-radius:10px; border:1px solid #FFB74D;
    }

    /* Navbar elegante */
    .navbar-ultra {
        background: linear-gradient(90deg,#FFB74D,#FF9800);
        box-shadow:0 4px 12px rgba(0,0,0,0.2);
        font-weight:500;
    }
    .navbar-ultra .nav-link {
        color:#fff; transition:0.3s;
    }
    .navbar-ultra .nav-link:hover {
        background: rgba(255,255,255,0.8);
        color:#FF6F00; border-radius:6px;
        transform:translateY(-2px);
        box-shadow:0 4px 10px rgba(0,0,0,0.2);
    }

    /* Cards premium con animación */
    .card-ultra {
        border:none; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.15);
        transition: transform 0.3s, box-shadow 0.3s, opacity 0.3s;
        opacity:0; transform: translateY(20px);
        animation: fadeInUp 0.5s forwards;
    }
    .card-ultra:hover {
        transform: translateY(-5px); box-shadow:0 8px 25px rgba(0,0,0,0.25);
    }

    @keyframes fadeInUp {
        to { opacity:1; transform: translateY(0);}
    }

    /* Ticket y panel */
    .ticket-panel { background:#fff; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.15); padding:20px; }

    /* Paginación */
    .pagination .page-link {
        background:#fff; border:1px solid #ddd; color:#FF8F00; font-weight:500; transition:0.3s;
    }
    .pagination .page-link:hover { background:#FFB74D; color:#fff; transform:scale(1.1); box-shadow:0 4px 12px rgba(0,0,0,0.15);}
    .pagination .active .page-link { background:#FF8F00; color:#fff; font-weight:bold; }

    </style>
<?php
}

function js() { ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php
}
?>
