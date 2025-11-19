<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "config.php";
session_start();

// Usuario actual (ajustar según login real)
$idusuario = isset($_SESSION['idusuario']) ? $_SESSION['idusuario'] : 1;

// Validar conexión
if (!$conexion) {
    die("Error de conexión con la base de datos");
}

// Verificar que llegan los datos
if (
    !isset($_POST['cliente']) ||
    !isset($_POST['tipo']) ||
    !isset($_POST['carrito']) ||
    !isset($_POST['total'])
) {
    echo "Datos incompletos";
    exit;
}

// Recibir datos
$cliente = mysqli_real_escape_string($conexion, $_POST['cliente']);
$tipo = mysqli_real_escape_string($conexion, $_POST['tipo']);
$total = floatval($_POST['total']);
$carrito = json_decode($_POST['carrito'], true);

if (empty($carrito)) {
    echo "El carrito está vacío.";
    exit;
}

// Registrar venta
$fecha = date('Y-m-d H:i:s');
$stmt = $conexion->prepare("INSERT INTO ventas (fecha, total, idusuario, cliente, tipo) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    die("Error en prepare: " . $conexion->error);
}
$stmt->bind_param("sdiss", $fecha, $total, $idusuario, $cliente, $tipo);

if ($stmt->execute()) {
    $idventa = $stmt->insert_id;
    $stmt->close();

    // Preparar detalle de venta
    $detalle = $conexion->prepare("INSERT INTO detalle_venta (idventa, idproducto, cantidad, subtotal) VALUES (?, ?, ?, ?)");
    if (!$detalle) {
        die("Error al preparar detalle: " . $conexion->error);
    }

    // Totales por categoría para reportes
    $totalPlatos = 0;
    $totalJugos = 0;

    foreach ($carrito as $item) {
        $idprod = intval($item['id']);
        $cantidad = intval($item['cantidad']);
        $precio = floatval($item['precio']);
        $subtotal = $cantidad * $precio;

        // Obtener categoría y stock
        $res = $conexion->query("SELECT categoria, stock FROM productos WHERE idproducto=$idprod");
        $prod = $res->fetch_assoc();
        $categoria = $prod['categoria'] ?? '';
        $stock = intval($prod['stock'] ?? 0);

        // Verificar stock solo si es bebida
        if (strtolower($categoria) === 'jugo' && $stock < $cantidad) {
            echo "⚠️ No hay suficiente stock para la bebida ID $idprod.";
            exit;
        }

        // Insertar detalle de venta
        $detalle->bind_param("iiid", $idventa, $idprod, $cantidad, $subtotal);
        $detalle->execute();

        // Descontar stock solo en bebidas
        if (strtolower($categoria) === 'jugo') {
            $conexion->query("UPDATE productos SET stock = stock - $cantidad WHERE idproducto = $idprod");
        }

        // Sumar al total por categoría
        if (strtolower($categoria) === 'plato') {
            $totalPlatos += $subtotal;
        } elseif (strtolower($categoria) === 'jugo') {
            $totalJugos += $subtotal;
        }
    }
    $detalle->close();

    // Insertar en tabla reportes
    $totalGeneral = $totalPlatos + $totalJugos;
    $fechaReporte = date('Y-m-d');
    $conexion->query("
        INSERT INTO reportes (idreporte, fecha, total_platos, total_jugos, total_general)
        VALUES ('Venta #$idventa', '$fechaReporte', $totalPlatos, $totalJugos, $totalGeneral)
    ");

    echo "✅ Pedido confirmado correctamente (Venta #$idventa)";
} else {
    echo "❌ Error al guardar la venta: " . $conexion->error;
}
?>
