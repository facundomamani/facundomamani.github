<?php
include "config.php";
date_default_timezone_set('America/La_Paz');

// Fecha actual (hoy)
$hoy = date('Y-m-d');

// --- CONSULTA PLATOS DEL DÍA ---
$sqlPlatos = "
SELECT p.nombreproducto, SUM(d.cantidad) AS cantidad, SUM(d.subtotal) AS total
FROM detalle_venta d
INNER JOIN productos p ON d.idproducto = p.idproducto
INNER JOIN ventas v ON v.idventa = d.idventa
WHERE p.categoria='plato' AND DATE(v.fecha) = '$hoy'
GROUP BY p.nombreproducto
ORDER BY total DESC";
$platos = mysqli_query($conexion, $sqlPlatos);

// --- CONSULTA JUGOS DEL DÍA ---
$sqlJugos = "
SELECT p.nombreproducto, SUM(d.cantidad) AS cantidad, SUM(d.subtotal) AS total
FROM detalle_venta d
INNER JOIN productos p ON d.idproducto = p.idproducto
INNER JOIN ventas v ON v.idventa = d.idventa
WHERE p.categoria='jugo' AND DATE(v.fecha) = '$hoy'
GROUP BY p.nombreproducto
ORDER BY total DESC";
$jugos = mysqli_query($conexion, $sqlJugos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte Diario - Don Pollo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f5f6fa; }
h1 { color: #e67e22; }
.card { border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.table th { background-color: #f1c40f; color: #222; }
.table .total { font-weight: bold; background-color: #ffeaa7; }
.btn-export { background-color:#e67e22; color:white; border-radius:8px; }
.btn-export:hover { background-color:#d35400; }
</style>
</head>
<body>
<div class="container mt-4 mb-5">
    <div class="text-center mb-4">
        <h1>Don Pollo - Reporte Diario (<?php echo date('d/m/Y'); ?>)</h1>
        <a href="generarpdfdia.php" class="btn btn-export">Exportar a PDF</a>
    </div>

    <div class="row g-4">
        <!-- PLATOS -->
        <div class="col-md-6">
            <div class="card p-3">
                <h4 class="text-center">Platos Vendidos</h4>
                <table class="table table-bordered table-striped mt-3">
                    <thead>
                        <tr><th>Producto</th><th>Cantidad</th><th>Total (Bs)</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $totalPlatos = 0;
                        while($fila = mysqli_fetch_assoc($platos)) {
                            echo "<tr>
                                <td>{$fila['nombreproducto']}</td>
                                <td>{$fila['cantidad']}</td>
                                <td>".number_format($fila['total'],2)."</td>
                            </tr>";
                            $totalPlatos += $fila['total'];
                        }
                        ?>
                        <tr class="total"><td colspan="2">TOTAL PLATOS</td><td><?php echo number_format($totalPlatos,2); ?> Bs</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- JUGOS -->
        <div class="col-md-6">
            <div class="card p-3">
                <h4 class="text-center">Jugos Vendidos</h4>
                <table class="table table-bordered table-striped mt-3">
                    <thead>
                        <tr><th>Producto</th><th>Cantidad</th><th>Total (Bs)</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $totalJugos = 0;
                        while($fila = mysqli_fetch_assoc($jugos)) {
                            echo "<tr>
                                <td>{$fila['nombreproducto']}</td>
                                <td>{$fila['cantidad']}</td>
                                <td>".number_format($fila['total'],2)."</td>
                            </tr>";
                            $totalJugos += $fila['total'];
                        }
                        ?>
                        <tr class="total"><td colspan="2">TOTAL JUGOS</td><td><?php echo number_format($totalJugos,2); ?> Bs</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mt-4 p-3 text-center">
        <h4 class="text-danger">TOTAL GENERAL: <?php echo number_format($totalPlatos + $totalJugos,2); ?> Bs</h4>
    </div>
</div>
</body>
</html>
