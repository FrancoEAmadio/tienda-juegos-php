const STORAGE_KEY = "carrito";
// Verificamos si index.php inyectó la variable que indica que hay sesión
const esLogueado = typeof window.usuarioLogueado !== 'undefined' && window.usuarioLogueado === true;

function loadCart(){
    if (esLogueado && typeof window.carritoBD !== 'undefined') {
        return window.carritoBD;
    }
    const data = localStorage.getItem(STORAGE_KEY);
    return data ? JSON.parse(data) : [];
}

let carrito = loadCart();

function saveCartLocal(carritoActualizado){
    if (!esLogueado) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(carritoActualizado));
    }
    actualizarUI();
}

function agregarAlPedido(id, nombre, precioFinal){
    // Usamos == para que coincida aunque uno sea string y el otro número
    const itemEnCarrito = carrito.find(p => p.id == id);
    if(itemEnCarrito){
        itemEnCarrito.cantidad += 1;
    } else {
        carrito.push({ id: id, nombre: nombre, precio: precioFinal, cantidad: 1 });
    }

    if (esLogueado) {
        // Impacta en base de datos de fondo
        fetch(`agregarAlCarrito.php?idJuego=${id}`).then(() => actualizarUI());
    } else {
        saveCartLocal(carrito);
    }
    alert("Agregado al carrito: " + nombre);
}

function eliminarDelCarrito(id){
    carrito = carrito.filter(p => p.id != id);
    if (esLogueado) {
        fetch(`eliminarDelCarrito.php?idJuego=${id}`).then(() => actualizarUI());
    } else {
        saveCartLocal(carrito);
    }
}

function vaciarCarrito(){
    carrito = [];
    if (esLogueado) {
        fetch('vaciarCarrito.php').then(() => actualizarUI());
    } else {
        saveCartLocal(carrito);
    }
}

function actualizarUI(){
    let count = 0;
    let total = 0;
    carrito.forEach(item => {
        count += parseInt(item.cantidad);
        total += parseFloat(item.precio) * parseInt(item.cantidad);
    });
    
    document.getElementById('badge-carrito').innerText = count;
    document.getElementById('total-carrito').innerText = total.toFixed(2);

    const lista = document.getElementById('lista-carrito');
    if(lista){
        lista.innerHTML = "";
        carrito.forEach(item => {
            lista.innerHTML += `
                <div style="background: rgba(0,0,0,0.5); padding: 10px; margin-bottom: 5px; border-radius: 5px;">
                    <p class="mb-1"><strong>${item.nombre}</strong></p>
                    <p class="mb-1 text-success">$${item.precio} x ${item.cantidad}</p>
                    <button class="btn btn-sm btn-danger" onclick="eliminarDelCarrito(${item.id})">Quitar</button>
                </div>
            `;
        });
    }
}

function mostrarCarrito() { 
    document.getElementById('overlay-carrito').style.display = 'flex'; 
    document.getElementById('overlay-carrito').style.flexDirection = 'column'; 
}
function cerrarCarrito() { 
    document.getElementById('overlay-carrito').style.display = 'none'; 
}

window.onload = actualizarUI;