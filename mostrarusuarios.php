<?php
include "config.php";

$por_pagina = 3;
$pagina = isset($_GET['pagina']) && (int)$_GET['pagina'] > 0 ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina - 1) * $por_pagina;

$buscar = isset($_POST['buscar']) ? trim($_POST['buscar']) : "";
if ($buscar != "") {
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario LIKE ? LIMIT ?, ?");
    $like = "%".$buscar."%";
    $stmt->bind_param("sii", $like, $inicio, $por_pagina);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $stmt_total = $conexion->prepare("SELECT COUNT(*) AS total FROM usuarios WHERE usuario LIKE ?");
    $stmt_total->bind_param("s", $like);
    $stmt_total->execute();
    $res_total = $stmt_total->get_result();
    $total = $res_total->fetch_assoc()['total'];
} else {
    $resultado = $conexion->query("SELECT * FROM usuarios LIMIT $inicio, $por_pagina");
    $total = $conexion->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'];
}

$paginas = ceil($total / $por_pagina);
?>

<div class="container py-4">
    <div class="row text-center mb-3">
        <div class="col-12">
            <h3 class="fw-bold text-primary">Usuarios - Don Pollo</h3>    
        </div>
    </div>

    <div class="row mb-3 d-flex justify-content-between align-items-center">
        <div class="col-auto">
            <a href="registrarusuario.php" class="btn btn-gradient-warning fw-bold shadow-sm">➕ Registrar Nuevo Usuario</a>
        </div>
        <div class="col-md-4">
            <form class="d-flex" role="search" method="post" action="">
                <input type="search" name="buscar" class="form-control rounded-start shadow-sm" placeholder="Buscar usuario" value="<?= htmlspecialchars($buscar) ?>">
                <button class="btn btn-gradient-warning rounded-end shadow-sm ms-1 fw-bold" type="submit">Buscar</button>
            </form>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12">
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-striped table-hover align-middle text-center bg-light mb-0">
                    <thead class="table-dark text-warning">
                        <tr>
                            <th>ID</th>
                            <th>USUARIO</th>
                            <th>NOMBRE COMPLETO</th>
                            <th>TELEFONO</th>
                            <th>ROL</th>
                            <th colspan="2">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado->num_rows > 0): ?>
                            <?php while($fila = $resultado->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $fila['idusuario'] ?></td>
                                    <td><?= htmlspecialchars($fila['usuario']) ?></td>
                                    <td><?= htmlspecialchars($fila['nombreusuario']) ?></td>
                                    <td><?= htmlspecialchars($fila['telefono']) ?></td>
                                    <td><?= htmlspecialchars($fila['rol']) ?></td>
                                    <td>
                                        <a href="editarusuario.php?id=<?= $fila['idusuario'] ?>" class="btn btn-gradient-warning fw-bold shadow-sm">✏️ Modificar</a>
                                    </td>
                                    <td>
                                        <a href="eliminarusuario.php?id=<?= $fila['idusuario'] ?>" class="btn btn-gradient-danger fw-bold shadow-sm" onclick="return confirm('¿Seguro que quieres eliminar este usuario?');">🗑️ Eliminar</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7">No se encontraron usuarios</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $paginas; $i++): ?>
                        <li class="page-item <?= ($pagina == $i) ? 'active' : '' ?>">
                            <a class="page-link shadow-sm rounded" href="?pagina=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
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

/* Paginación elegante */
.pagination .page-link {
    background-color: #fff;
    border: 1px solid #ddd;
    color: #FF8F00;
    font-weight: 500;
    transition: all 0.3s ease;
}
.pagination .page-link:hover {
    background-color: #FFB74D;
    color: #fff;
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.pagination .active .page-link {
    background-color: #FF8F00;
    color: #fff;
    font-weight: bold;
}

/* Inputs de búsqueda */
.form-control {
    border-radius: 10px;
    border: 1px solid #FFB74D;
}
</style>
