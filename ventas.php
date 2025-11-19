<?php
session_start();
include "config.php";

// Validar sesión
if(!isset($_SESSION['nombreusuario'])){
    header("Location: login.php");
    exit();
}

// Solo admin y cajero pueden ver esta página
if($_SESSION['rol'] != 'admin' && $_SESSION['rol'] != 'cajero'){
    echo "Acceso denegado.";
    exit();
}

// Crear carrito si no existe
if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito'] = [];
}

// Obtener productos de la base de datos
$platos = [];
$jugos = [];
$res = mysqli_query($conexion, "SELECT * FROM productos");
if($res){
    $productos = mysqli_fetch_all($res, MYSQLI_ASSOC);
    foreach($productos as $p){
        if(isset($p['categoria']) && strtolower($p['categoria'])=='jugo'){
            $jugos[] = $p;
        } else {
            $platos[] = $p;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>POS Profesional - Don Pollo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    color: #fff;
    margin: 0;
    min-height: 100vh;
    background-color: #1a1a1a; /* Gris oscuro elegante */
    position: relative;
}

/* Imagen de fondo opcional con overlay oscuro */
body::before {
    content: "";
    position: fixed;
    top:0; left:0; width:100%; height:100%;
    background: url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=1600&q=80') no-repeat center center;
    background-size: cover;
    filter: brightness(0.4); /* oscurece la imagen */
    z-index: -1;
}

/* Titulos */
h2 { color: #ff7b00; font-weight: 700; }

/* Cards */
.card-product {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.35);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background: rgba(30,30,30,0.85); /* fondo oscuro transparente para cards */
    color: #fff;
}
.card-product:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.5);
}
.card-product h5 { font-weight: 600; color: #ff7b00; }
.card-product p { font-weight: 500; color: #fff; }

/* Botones */
.btn-primary {
    background-color: #ff7b00;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background-color: #e46e00;
    transform: scale(1.05);
}

/* Ticket */
.ticket-container {
    background: rgba(30,30,30,0.95);
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
    position: sticky;
    top: 20px;
}
.ticket-item span { font-weight: 500; }
#total { font-weight: 700; color: #ff7b00; }

/* Inputs */
input.form-control, select.form-select {
    border-radius: 50px;
    padding: 8px 15px;
    background: rgba(255,255,255,0.1);
    color: #fff;
    border: 1px solid #ff7b00;
}
input.form-control::placeholder, select.form-select option {
    color: #ccc;
}
</style>

</head>
<body>
<div class="container py-4">
<h2 class="text-center mb-4">Ventas - Don Pollo</h2>
<div class="row">
    <!-- Panel productos -->
    <div class="col-md-8">
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#platosTab">Platos</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#jugosTab">Jugos/Bebidas</button></li>
        </ul>
        <div class="tab-content">
            <!-- Platos -->
            <div class="tab-pane fade show active" id="platosTab">
                <div class="row g-3">
                    <?php foreach($platos as $p): ?>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="card card-product text-center p-3">
                            <h5><?= htmlspecialchars($p['nombreproducto']) ?></h5>
                            <p>Precio: <b><?= number_format($p['precio'],2) ?> Bs</b></p>
                            <input type="number" min="1" value="1" class="form-control mb-2 cantidad">
                            <button class="btn btn-primary agregar" 
                                    data-id="<?= $p['idproducto'] ?>" 
                                    data-nombre="<?= htmlspecialchars($p['nombreproducto']) ?>" 
                                    data-precio="<?= $p['precio'] ?>">➕ Agregar
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- Jugos / Bebidas -->
            <div class="tab-pane fade" id="jugosTab">
                <div class="row g-3">
                    <?php foreach($jugos as $j): ?>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="card card-product text-center p-3">
                            <h5><?= htmlspecialchars($j['nombreproducto']) ?></h5>
                            <p>Precio: <b><?= number_format($j['precio'],2) ?> Bs</b></p>
                            <p>Stock: <span class="stock" data-stock="<?= $j['stock'] ?>"><?= $j['stock'] ?></span></p>
                            <input type="number" min="1" value="1" class="form-control mb-2 cantidad">
                            <button class="btn btn-primary agregar" 
                                    data-id="<?= $j['idproducto'] ?>" 
                                    data-nombre="<?= htmlspecialchars($j['nombreproducto']) ?>" 
                                    data-precio="<?= $j['precio'] ?>" 
                                    data-stock="<?= $j['stock'] ?>">➕ Agregar
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel ticket -->
    <div class="col-md-4">
        <div class="ticket-container">
            <h5 class="text-center mb-3">Ticket</h5>
            <div id="ticketItems"></div>
            <hr>
            <h5>Total: <span id="total">0.00</span> Bs</h5>
            <div class="mb-2">
                <label>Nombre del Cliente:</label>
                <input type="text" id="nombreCliente" class="form-control" placeholder="Cliente">
            </div>
            <div class="mb-2">
                <label>Tipo de venta:</label>
                <select id="tipoVenta" class="form-select">
                    <option value="Local">Para Mesa</option>
                    <option value="Para llevar">Para llevar</option>
                </select>
            </div>
            <div class="mb-2">
                <label>Efectivo:</label>
                <input type="number" id="efectivo" class="form-control" placeholder="Ingrese efectivo">
            </div>
            <h6>Cambio: <span id="cambio">0.00</span> Bs</h6>
            <div class="d-grid gap-2 mt-3">
                <button class="btn btn-primary" id="confirmar"> Confirmar & Imprimir Pedido</button>
                <?php if($_SESSION['rol'] == 'admin'): ?>
    <a href="inicio.php" class="btn btn-primary"> Volver al Menú</a>
<?php else: ?>
    <button class="btn btn-secondary" disabled>Volver al Menú (No permitido)</button>
<?php endif; ?>

                <button class="btn btn-primary" id="cancelar"> Cancelar Pedido</button>
            </div>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ duration: 800, once: true });

let carrito = [];
let total = 0;

function renderTicket(){ 
    let html=''; 
    total=0; 
    carrito.forEach((p,i)=>{ 
        let subtotal=p.cantidad*p.precio; 
        total+=subtotal; 
        html+=`<div class="ticket-item d-flex justify-content-between align-items-center mb-1">
                <span>${p.nombre} (${p.cantidad})</span>
                <span>${subtotal.toFixed(2)} Bs</span>
                <button class="btn btn-sm btn-danger" onclick="eliminarProducto(${i})">✖</button>
               </div>`;
    }); 
    document.getElementById('ticketItems').innerHTML=html; 
    document.getElementById('total').innerText=total.toFixed(2); 
    calcularCambio();
}

function eliminarProducto(index){ 
    let item = carrito[index];
    let stockEl = document.querySelector(`.agregar[data-id='${item.id}']`)?.closest('.card-product')?.querySelector('.stock');
    if(stockEl){
        let stock = parseInt(stockEl.dataset.stock);
        stock += item.cantidad;
        stockEl.dataset.stock = stock;
        stockEl.innerText = stock;
    }
    carrito.splice(index,1); 
    renderTicket();
}

function calcularCambio(){ 
    let efectivo=parseFloat(document.getElementById('efectivo').value)||0; 
    document.getElementById('cambio').innerText=(efectivo-total).toFixed(2);
}

document.getElementById('cancelar').addEventListener('click', ()=>{
    if(confirm("¿Desea cancelar el pedido?")){
        carrito.forEach(item=>{
            let stockEl = document.querySelector(`.agregar[data-id='${item.id}']`)?.closest('.card-product')?.querySelector('.stock');
            if(stockEl){
                let stock = parseInt(stockEl.dataset.stock);
                stock += item.cantidad;
                stockEl.dataset.stock = stock;
                stockEl.innerText = stock;
            }
        });
        carrito=[]; total=0; renderTicket(); 
        document.getElementById('efectivo').value=''; 
        document.getElementById('nombreCliente').value=''; 
        document.getElementById('tipoVenta').value='Local';
    }
});

document.getElementById('efectivo').addEventListener('input', calcularCambio);

document.querySelectorAll('.agregar').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        let card = btn.closest('.card-product');
        let cantidadInput = card.querySelector('.cantidad');
        let stockEl = card.querySelector('.stock'); // Solo bebidas tienen esto
        let cantidad = parseInt(cantidadInput.value);
        if(stockEl){
            let stock = parseInt(stockEl.dataset.stock);
            if(cantidad > stock){
                alert("No hay suficiente stock disponible");
                return;
            }
        }

        let id = btn.dataset.id;
        let nombre = btn.dataset.nombre;
        let precio = parseFloat(btn.dataset.precio);

        let item = carrito.find(i=>i.id==id);
        if(item){
            item.cantidad += cantidad;
        } else {
            carrito.push({id,nombre,precio,cantidad});
        }

        if(stockEl){
            let stock = parseInt(stockEl.dataset.stock) - cantidad;
            stockEl.dataset.stock = stock;
            stockEl.innerText = stock;
        }

        cantidadInput.value = 1;
        renderTicket();
    });
});

// Confirmar venta
document.getElementById('confirmar').addEventListener('click', ()=>{
    if(carrito.length===0){ alert("No hay productos en el carrito"); return;}
    let cliente=document.getElementById('nombreCliente').value||"Cliente";
    let tipo=document.getElementById('tipoVenta').value;
    let totalVenta=total;
    let formData=new FormData();
    formData.append('cliente',cliente);
    formData.append('tipo',tipo);
    formData.append('total',totalVenta);
    formData.append('carrito',JSON.stringify(carrito));
    fetch('guardarventa.php',{method:'POST',body:formData})
    .then(res=>res.text())
    .then(data=>{
        alert(data);
        if(data.includes("✅")){
            let fechaObj=new Date();
            let fecha=fechaObj.toLocaleDateString();
            let hora=fechaObj.toLocaleTimeString();
            let contenido=`<pre>
       DON POLLO
--------------------------------
Fecha: ${fecha}   Hora: ${hora}
Cliente: ${cliente}   Tipo: ${tipo}
--------------------------------
CANT  PRODUCTO           P.U.    SUBTOTAL
`;
            carrito.forEach(p=>{
                let subtotal=p.cantidad*p.precio;
                let nombreProd=p.nombre.padEnd(18,' ').substring(0,18);
                let cantidad=String(p.cantidad).padStart(3,' ');
                let pu=p.precio.toFixed(2).padStart(6,' ');
                let sub=subtotal.toFixed(2).padStart(7,' ');
                contenido+=`${cantidad}  ${nombreProd} ${pu} ${sub}\n`;
            });
            contenido+=`--------------------------------
TOTAL: ${total.toFixed(2)} Bs

Gracias por su preferencia!
</pre>`;
            let ventana=window.open('','PRINT','height=600,width=400');
            ventana.document.write('<html><head><title>Ticket</title></head><body>');
            ventana.document.write(contenido);
            ventana.document.write('</body></html>');
            ventana.document.close();
            ventana.focus();
            ventana.print();
            carrito=[]; total=0; renderTicket(); 
            document.getElementById('efectivo').value=''; 
            document.getElementById('nombreCliente').value=''; 
            document.getElementById('tipoVenta').value='Local';
        }
    }).catch(err=>console.error("Error al guardar la venta:",err));
});
</script>
</body>
</html>
