<?php
include "config.php";

// Obtener productos separados
$platos = mysqli_query($conexion, "SELECT * FROM productos WHERE categoria='plato'");
$jugos = mysqli_query($conexion, "SELECT * FROM productos WHERE categoria='jugo'");
?>

<div class="container py-4">
    <div class="row text-center mb-4">
        <div class="col-12">
            <h3 class="fw-bold text-primary">Menú de Productos - Don Pollo</h3>
        </div>
    </div>

    <!-- PLATOS -->
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="text-warning">🍗 Platos</h4>
            <a href="registrarproducto.php" class="btn btn-gradient-warning fw-bold shadow-sm">➕ Registrar Nuevo Producto</a>
        </div>
    </div>
    <div class="row mb-5">
        <div class="col-12">
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-hover table-striped text-center align-middle bg-light">
                    <thead class="table-dark text-warning">
                        <tr>
                            <th>ID</th>
                            <th>PRODUCTO</th>
                            <th>PRECIO (Bs)</th>
                            <th>STOCK</th>
                            <th colspan="2">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($p = mysqli_fetch_assoc($platos)): ?>
                        <tr>
                            <td><?= $p['idproducto'] ?></td>
                            <td><?= htmlspecialchars($p['nombreproducto']) ?></td>
                            <td><?= number_format($p['precio'],2) ?></td>
                            <td>—</td> <!-- Platos sin stock -->
                            <td><a href="editarproducto.php?id=<?= $p['idproducto'] ?>" class="btn btn-gradient-warning fw-bold shadow-sm">✏️ Modificar</a></td>
                            <td><a href="eliminarproducto.php?id=<?= $p['idproducto'] ?>" class="btn btn-gradient-danger fw-bold shadow-sm" onclick="return confirm('¿Seguro que quieres eliminar este producto?');">🗑️ Eliminar</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- JUGOS / BEBIDAS -->
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="text-info">🥤 Bebidas / Jugos</h4>
        </div>
    </div>
    <div class="row mb-5">
        <div class="col-12">
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-hover table-striped text-center align-middle bg-light">
                    <thead class="table-dark text-info">
                        <tr>
                            <th>ID</th>
                            <th>PRODUCTO</th>
                            <th>PRECIO (Bs)</th>
                            <th>STOCK</th>
                            <th colspan="2">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($j = mysqli_fetch_assoc($jugos)): ?>
                        <tr>
                            <td><?= $j['idproducto'] ?></td>
                            <td><?= htmlspecialchars($j['nombreproducto']) ?></td>
                            <td><?= number_format($j['precio'],2) ?></td>
                            <td><?= $j['stock'] ?></td>
                            <td><a href="editarproducto.php?id=<?= $j['idproducto'] ?>" class="btn btn-gradient-warning fw-bold shadow-sm">✏️ Modificar</a></td>
                            <td><a href="eliminarproducto.php?id=<?= $j['idproducto'] ?>" class="btn btn-gradient-danger fw-bold shadow-sm" onclick="return confirm('¿Seguro que quieres eliminar este producto?');">🗑️ Eliminar</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
/* Botones con gradiente premium */
.btn-gradient-warning {
    background: linear-gradient(90deg, #FFA726, #FF8F00);
    color: #fff;
    transition: all 0.3s ease;
}
.btn-gradient-warning:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}

/* Botones eliminar con gradiente rojo */
.btn-gradient-danger {
    background: linear-gradient(90deg, #EF5350, #E53935);
    color: #fff;
    transition: all 0.3s ease;
}
.btn-gradient-danger:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}

/* Tabla premium */
.table-hover tbody tr:hover {
    background-color: rgba(255, 167, 38, 0.2);
    transform: scale(1.01);
    transition: all 0.2s ease;
}

/* Títulos de sección animados */
h4 {
    transition: all 0.3s ease;
}
h4:hover {
    transform: translateX(5px);
    text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
}

/* Inputs y buscador */
.form-control {
    border-radius: 10px;
    border: 1px solid #FFB74D;
}
</style>
