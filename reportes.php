<?php
include "config.php";
date_default_timezone_set('America/La_Paz');

// Fecha actual
$hoy = date('Y-m-d');
$mesActual = date('m');
$anioActual = date('Y');

// ------------------- REPORTE DIARIO -------------------
$sqlDiario = "
SELECT p.nombreproducto, SUM(d.cantidad) AS cantidad, SUM(d.subtotal) AS total, p.categoria
FROM detalle_venta d
INNER JOIN productos p ON d.idproducto = p.idproducto
INNER JOIN ventas v ON v.idventa = d.idventa
WHERE DATE(v.fecha) = '$hoy'
GROUP BY p.nombreproducto, p.categoria
ORDER BY total DESC";
$resDiario = mysqli_query($conexion, $sqlDiario);

// ------------------- REPORTE MENSUAL -------------------
$sqlMensual = "
SELECT p.nombreproducto, SUM(d.cantidad) AS cantidad, SUM(d.subtotal) AS total, p.categoria
FROM detalle_venta d
INNER JOIN productos p ON d.idproducto = p.idproducto
INNER JOIN ventas v ON v.idventa = d.idventa
WHERE MONTH(v.fecha) = '$mesActual' AND YEAR(v.fecha) = '$anioActual'
GROUP BY p.nombreproducto, p.categoria
ORDER BY total DESC";
$resMensual = mysqli_query($conexion, $sqlMensual);

// ------------------- REPORTE TOTAL -------------------
$sqlTotal = "
SELECT p.nombreproducto, SUM(d.cantidad) AS cantidad, SUM(d.subtotal) AS total, p.categoria
FROM detalle_venta d
INNER JOIN productos p ON d.idproducto = p.idproducto
INNER JOIN ventas v ON v.idventa = d.idventa
GROUP BY p.nombreproducto, p.categoria
ORDER BY total DESC";
$resTotal = mysqli_query($conexion, $sqlTotal);

// Función para calcular totales por categoría
function totalesPorCategoria($res, $categoria){
    $totalCat = 0;
    mysqli_data_seek($res,0); // reiniciar puntero
    while($fila = mysqli_fetch_assoc($res)){
        if($fila['categoria']==$categoria) $totalCat += $fila['total'];
    }
    return $totalCat;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reportes - Don Pollo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f5f6fa; font-family: 'Poppins', sans-serif;}
h1 { color: #e67e22; }
.card { border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.table th { background-color: #f1c40f; color: #222; }
.table .total { font-weight: bold; background-color: #ffeaa7; }
.btn-export { background-color:#e67e22; color:white; border-radius:8px; }
.btn-export:hover { background-color:#d35400; }
.nav-tabs .nav-link.active { background-color: #ff7b00; color:white; border-radius:8px; }
.nav-tabs .nav-link { border-radius:8px; }
</style>
</head>
<body>
<div class="container mt-4 mb-5">
    <div class="text-center mb-4">
        <h1>Don Pollo - Reportes</h1>
    </div>

    <ul class="nav nav-tabs mb-4" id="tabReporte" role="tablist">
      <li class="nav-item">
        <button class="nav-link active" id="diario-tab" data-bs-toggle="tab" data-bs-target="#diario">Diario</button>
      </li>
      <li class="nav-item">
        <button class="nav-link" id="mensual-tab" data-bs-toggle="tab" data-bs-target="#mensual">Mensual</button>
      </li>
      <li class="nav-item">
        <button class="nav-link" id="total-tab" data-bs-toggle="tab" data-bs-target="#total">Total</button>
      </li>
    </ul>

    <div class="tab-content">
        <!-- REPORTE DIARIO -->
        <div class="tab-pane fade show active" id="diario">
            <div class="row g-4">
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
                                mysqli_data_seek($resDiario,0);
                                while($fila = mysqli_fetch_assoc($resDiario)){
                                    if($fila['categoria']=='plato'){
                                        echo "<tr>
                                        <td>{$fila['nombreproducto']}</td>
                                        <td>{$fila['cantidad']}</td>
                                        <td>".number_format($fila['total'],2)."</td>
                                        </tr>";
                                        $totalPlatos += $fila['total'];
                                    }
                                }
                                ?>
                                <tr class="total"><td colspan="2">TOTAL PLATOS</td><td><?php echo number_format($totalPlatos,2); ?> Bs</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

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
                                mysqli_data_seek($resDiario,0);
                                while($fila = mysqli_fetch_assoc($resDiario)){
                                    if($fila['categoria']=='jugo'){
                                        echo "<tr>
                                        <td>{$fila['nombreproducto']}</td>
                                        <td>{$fila['cantidad']}</td>
                                        <td>".number_format($fila['total'],2)."</td>
                                        </tr>";
                                        $totalJugos += $fila['total'];
                                    }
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

        <!-- REPORTE MENSUAL -->
        <div class="tab-pane fade" id="mensual">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card p-3">
                        <h4 class="text-center">Platos Mensual</h4>
                        <table class="table table-bordered table-striped mt-3">
                            <thead>
                                <tr><th>Producto</th><th>Cantidad</th><th>Total (Bs)</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                $totalPlatosMes = 0;
                                mysqli_data_seek($resMensual,0);
                                while($fila = mysqli_fetch_assoc($resMensual)){
                                    if($fila['categoria']=='plato'){
                                        echo "<tr>
                                        <td>{$fila['nombreproducto']}</td>
                                        <td>{$fila['cantidad']}</td>
                                        <td>".number_format($fila['total'],2)."</td>
                                        </tr>";
                                        $totalPlatosMes += $fila['total'];
                                    }
                                }
                                ?>
                                <tr class="total"><td colspan="2">TOTAL PLATOS</td><td><?php echo number_format($totalPlatosMes,2); ?> Bs</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3">
                        <h4 class="text-center">Jugos Mensual</h4>
                        <table class="table table-bordered table-striped mt-3">
                            <thead>
                                <tr><th>Producto</th><th>Cantidad</th><th>Total (Bs)</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                $totalJugosMes = 0;
                                mysqli_data_seek($resMensual,0);
                                while($fila = mysqli_fetch_assoc($resMensual)){
                                    if($fila['categoria']=='jugo'){
                                        echo "<tr>
                                        <td>{$fila['nombreproducto']}</td>
                                        <td>{$fila['cantidad']}</td>
                                        <td>".number_format($fila['total'],2)."</td>
                                        </tr>";
                                        $totalJugosMes += $fila['total'];
                                    }
                                }
                                ?>
                                <tr class="total"><td colspan="2">TOTAL JUGOS</td><td><?php echo number_format($totalJugosMes,2); ?> Bs</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card mt-4 p-3 text-center">
                <h4 class="text-danger">TOTAL GENERAL MENSUAL: <?php echo number_format($totalPlatosMes + $totalJugosMes,2); ?> Bs</h4>
            </div>
        </div>

        <!-- REPORTE TOTAL -->
        <div class="tab-pane fade" id="total">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card p-3">
                        <h4 class="text-center">Platos Totales</h4>
                        <table class="table table-bordered table-striped mt-3">
                            <thead>
                                <tr><th>Producto</th><th>Cantidad</th><th>Total (Bs)</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                $totalPlatosTot = 0;
                                mysqli_data_seek($resTotal,0);
                                while($fila = mysqli_fetch_assoc($resTotal)){
                                    if($fila['categoria']=='plato'){
                                        echo "<tr>
                                        <td>{$fila['nombreproducto']}</td>
                                        <td>{$fila['cantidad']}</td>
                                        <td>".number_format($fila['total'],2)."</td>
                                        </tr>";
                                        $totalPlatosTot += $fila['total'];
                                    }
                                }
                                ?>
                                <tr class="total"><td colspan="2">TOTAL PLATOS</td><td><?php echo number_format($totalPlatosTot,2); ?> Bs</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3">
                        <h4 class="text-center">Jugos Totales</h4>
                        <table class="table table-bordered table-striped mt-3">
                            <thead>
                                <tr><th>Producto</th><th>Cantidad</th><th>Total (Bs)</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                $totalJugosTot = 0;
                                mysqli_data_seek($resTotal,0);
                                while($fila = mysqli_fetch_assoc($resTotal)){
                                    if($fila['categoria']=='jugo'){
                                        echo "<tr>
                                        <td>{$fila['nombreproducto']}</td>
                                        <td>{$fila['cantidad']}</td>
                                        <td>".number_format($fila['total'],2)."</td>
                                        </tr>";
                                        $totalJugosTot += $fila['total'];
                                    }
                                }
                                ?>
                                <tr class="total"><td colspan="2">TOTAL JUGOS</td><td><?php echo number_format($totalJugosTot,2); ?> Bs</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card mt-4 p-3 text-center">
                <h4 class="text-danger">TOTAL GENERAL HISTÓRICO: <?php echo number_format($totalPlatosTot + $totalJugosTot,2); ?> Bs</h4>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
