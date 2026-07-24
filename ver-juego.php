<?php
include_once "./utiles.php";
$id = $get->id ?? null;
if (!$id) { header("Location: ./"); exit; }

$intento = baseDatos("gamefy.db")->recuperar("SELECT * FROM TJuegos WHERE _id = ?", $id);
if ($intento->cantidad == 0) { header("Location: ./"); exit; }
$juego = $intento->items[0];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($juego->_nombre) ?> - Gamefy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
    <div class="container mt-5">
        <div class="row bg-secondary p-4 rounded shadow">
            <div class="col-md-5">
                <img src="<?= htmlspecialchars($juego->_imagen) ?>" class="img-fluid rounded" alt="Portada de <?= htmlspecialchars($juego->_nombre) ?>">
            </div>
            <div class="col-md-7 d-flex flex-column justify-content-center">
                <h1 class="display-4"><?= htmlspecialchars($juego->_nombre) ?></h1>
                <h4 class="text-info"><?= htmlspecialchars($juego->_categoria) ?></h4>
                <hr class="text-white">
                <p class="fs-5 mt-2"><?= htmlspecialchars($juego->_descripcion) ?></p>
                <div class="mt-4 mb-4">
                    <?php if($juego->_oferta == 1): ?>
                        <s class="text-white-50 fs-4">$<?= $juego->_precio ?></s> 
                        <span class="text-success fw-bold fs-2 ms-2">$<?= $juego->_precio * 0.9 ?></span>
                        <?php $precioFinal = $juego->_precio * 0.9; ?>
                    <?php else: ?>
                        <span class="fw-bold fs-2">$<?= $juego->_precio ?></span>
                        <?php $precioFinal = $juego->_precio; ?>
                    <?php endif; ?>
                </div>
                <div>
                    <button class="btn btn-success btn-lg" onclick="agregarAlPedido(<?= $juego->_id ?>, '<?= addslashes($juego->_nombre) ?>', <?= $precioFinal ?>)">
                        Agregar al carrito
                    </button>
                    <a href="./" class="btn btn-outline-light btn-lg ms-2">Volver</a>
                </div>
            </div>
        </div>
    </div>
    <script src="carrito.js"></script>
</body>
</html>