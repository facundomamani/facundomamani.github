<?php
session_start();
include "config.php";
include "funciones.php"; // estilos y scripts
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Producto - Don Pollo</title>
    <?php css(); ?>
    <style>
        body {
            background: linear-gradient(135deg, #FFE0B2, #FFB74D);
            font-family: 'Poppins', sans-serif;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }
        h3 { color: #FF6F00; font-weight: 700; }
        .form-control, .form-select {
            border-radius: 50px;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.1);
            padding: 10px 15px;
        }
        .btn-warning {
            background: linear-gradient(90deg, #FFA726, #FF8F00);
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-warning:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }
        .btn-secondary {
            border-radius: 50px;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="col-md-8 mx-auto">
        <div class="card p-4">
            <h3 class="text-center mb-4">Registrar Nuevo Producto</h3>

            <form method="post" action="guardarproducto.php" id="formProducto">
                <div class="mb-3">
                    <label class="form-label">Nombre del Producto</label>
                    <input type="text" name="nombreproducto" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio (Bs)</label>
                    <input type="number" step="0.01" min="0.01" name="precio" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" min="0" name="stock" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Categoría</label>
                    <select name="categoria" class="form-select" required>
                        <option value="">-- Seleccionar --</option>
                        <option value="plato">Plato</option>
                        <option value="jugo">Jugo/Bebida</option>
                    </select>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-warning">Registrar Producto</button>
                </div>
            </form>

            <div class="text-center mt-3">
                <a href="productos.php" class="btn btn-secondary w-100">Volver a Productos</a>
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
