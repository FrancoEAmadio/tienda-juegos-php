<?php
include_once "utiles.php";
$base = baseDatos("gamefy.db");

// Buscador GET
$busqueda = isset($get->q) ? $get->q : '';
if($busqueda != '') {
    // Los dobles %% son para que sprintf no confunda el % de LIKE de SQL
    $TJuegos = $base->recuperar("SELECT * FROM TJuegos WHERE _nombre LIKE ?","%{$busqueda}%");
} else {
    $TJuegos = $base->recuperar("SELECT * FROM TJuegos");
}

// Variables para pasarle al JS
$carritoBD = [];
$esLogueado = false;

if (sesion("iniciada")->existe()) {
    $esLogueado = true;
    $idUsuario = sesion("idUsuario")->valor;
    
    // Traemos el carrito del usuario con un JOIN para obtener nombre y precio actual
    $sql = "SELECT c._idJuego as id, j._nombre as nombre, 
                   CASE WHEN j._oferta = 1 THEN (j._precio * 0.9) ELSE j._precio END as precio, 
                   c._cantidad as cantidad 
            FROM TCarrito c 
            INNER JOIN TJuegos j ON c._idJuego = j._id 
            WHERE c._idUsuario = ?";
            
    $intento = baseDatos("gamefy.db")->recuperar($sql, $idUsuario);
    if (!$intento->error) {
        $carritoBD = $intento->items;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/gamefy/style.css">
    <link rel="stylesheet" href="/gamefy/style-gradient.css">
    <title>Gamefy</title>
    <script>
    // Le pasamos el estado de sesión y el carrito de la BD al frontend
    window.usuarioLogueado = <?= $esLogueado ?>;
    window.carritoBD = <?= json_encode($carritoBD) ?>;
</script>
<script src="carrito.js"></script>
</head>
<body>
    <div id="app">
        <header class="site-header box p-3 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <a href="/gamefy/index.php" class="logo text-white text-decoration-none">Gamefy</a>
            <div class="d-flex align-items-center gap-3">
                <?php if(sesion("iniciada")->existe()): ?>
                    <span>Hola, <?= sesion("username")->valor ?></span>
                    <button class="btn btn-success btn-sm" onclick="idDialogoAgregar.showModal()">Agregar Juego</button>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">Salir</a>
                <?php else: ?>
                    <button class="btn btn-primary btn-sm" onclick="idDialogoLogin.showModal()">Ingresar</button>
                    <button class="btn btn-outline-light btn-sm" onclick="idDialogoRegistro.showModal()">Registrarse</button>
                <?php endif; ?>

                <div class="carrito-icono" onclick="mostrarCarrito()" style="cursor: pointer; position: relative;">
                    <img src="/gamefy/images/cart-icon.png" alt="carrito" width="30">
                    <span id="badge-carrito" class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill">0</span>
                </div>
            </div>
        </header>

        <main class="container">
            <?php if(sesion("error")->existe()): ?>
                <div class="alert alert-danger"><?= sesion("error")->valor ?></div>
                <?php sesion("error")->borrar(); ?>
            <?php endif; ?>

            <form action="index.php" method="GET" class="d-flex mb-4 w-50 mx-auto">
                <input type="text" name="q" class="form-control me-2" placeholder="Buscar juego..." value="<?= htmlspecialchars($busqueda) ?>">
                <button type="submit" class="btn btn-light">Buscar</button>
            </form>

            <div class="cards-container d-flex flex-wrap gap-3 justify-content-center">
                <?php foreach($TJuegos->items as $cadaJuego): ?>
                    <?php include "renderJuego.php"; ?>
                <?php endforeach; ?>
                <?php if($TJuegos->cantidad == 0) echo "<h3 class='text-center mt-5'>No se encontraron juegos.</h3>"; ?>
            </div>
        </main>

        <dialog id="idDialogoLogin" style="padding: 20px; border-radius: 10px; border: none; background: #1a1a2e; color: white;">
            <h3>Iniciar Sesión</h3>
            <form action="procesar-iniciarsesion.php" method="POST">
                <div class="mb-3"><label>Usuario:</label> <input type="text" name="nmUsername" class="form-control" required></div>
                <div class="mb-3"><label>Contraseña:</label> <input type="password" name="nmPassword" class="form-control" required></div>
                <button type="submit" class="btn btn-primary w-100">Ingresar</button>
            </form>
            <button class="btn btn-danger btn-sm mt-3 w-100" onclick="idDialogoLogin.close()">Cerrar</button>
        </dialog>

        <dialog id="idDialogoRegistro" style="padding: 20px; border-radius: 10px; border: none; background: #1a1a2e; color: white;">
            <h3>Registrarse</h3>
            <form action="procesar-registrarse.php" method="POST">
                <div class="mb-3"><label>Usuario:</label> <input type="text" name="nmUsername" class="form-control" required></div>
                <div class="mb-3"><label>Contraseña:</label> <input type="password" name="nmPassword" class="form-control" required></div>
                <button type="submit" class="btn btn-success w-100">Registrarme</button>
            </form>
            <button class="btn btn-danger btn-sm mt-3 w-100" onclick="idDialogoRegistro.close()">Cerrar</button>
        </dialog>

        <dialog id="idDialogoAgregar" style="padding: 20px; border-radius: 10px; border: none; background: #1a1a2e; color: white;">
            <h3>Agregar Nuevo Juego</h3>
            <form action="procesar-agregarjuego.php" method="POST">
                <div class="mb-2"><label>Nombre:</label> <input type="text" name="nmNombre" class="form-control" required></div>
                <div class="mb-2"><label>Categoría:</label> <input type="text" name="nmCategoria" class="form-control" required></div>
                <div class="mb-2"><label>Precio:</label> <input type="number" step="0.01" name="nmPrecio" class="form-control" required></div>
                <div class="mb-2"><label>Link Imagen:</label> <input type="text" name="nmImagen" class="form-control" value="images/default.jpg"></div>
                <button type="submit" class="btn btn-success w-100 mt-2">Guardar</button>
            </form>
            <button class="btn btn-danger btn-sm mt-3 w-100" onclick="idDialogoAgregar.close()">Cancelar</button>
        </dialog>

        <div id="overlay-carrito" style="display:none; position:fixed; top:0; right:0; width:320px; height:100%; background:#16213e; z-index:2000; padding:20px; border-left: 1px solid #c8c5c5;">
            <div class="d-flex justify-content-between mb-3">
                <h3>Carrito</h3>
                <button onclick="cerrarCarrito()" class="btn btn-sm btn-danger">X</button>
            </div>
            <div id="lista-carrito" style="flex-grow: 1; overflow-y: auto;"></div>
            <div class="mt-auto pt-3 border-top">
                <h4>Total: $<span id="total-carrito">0</span></h4>
                <button onclick="vaciarCarrito()" class="btn btn-warning w-100 mt-2">Vaciar Carrito</button>
            </div>
        </div>
    </div>
    <script src="/gamefy/carrito.js"></script>
</body>
</html>