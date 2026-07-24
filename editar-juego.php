<?php
include_once "./utiles.php";

// Validamos que haya sesión y un ID por GET
if(!sesion("iniciada")->existe() || !isset($get->id)){
    header("Location: ./");
    exit;
}

$idJuego = $get->id;
$idUsuario = sesion("idUsuario")->valor;

// Verificamos que el juego exista y que el usuario actual sea el DUEÑO
$intento = baseDatos("gamefy.db")->recuperar("SELECT * FROM TJuegos WHERE _id = ? AND _idUsuario = ?", $idJuego, $idUsuario);

if($intento->cantidad == 0){
    // Si no es el dueño o el juego no existe, lo pateamos al inicio
    header("Location: ./");
    exit;
}

$juego = $intento->items[0];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar <?= htmlspecialchars($juego->_nombre) ?> - Gamefy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card bg-secondary text-white shadow">
            <div class="card-header bg-primary">
                <h3 class="mb-0">Editar Juego</h3>
            </div>
            <div class="card-body bg-dark">
                <form action="procesar-editarjuego.php" method="POST">
                    <input type="hidden" name="idJuego" value="<?= $juego->_id ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre del Juego</label>
                        <input type="text" name="nmNombre" class="form-control" value="<?= htmlspecialchars($juego->_nombre) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categoría</label>
                        <input type="text" name="nmCategoria" class="form-control" value="<?= htmlspecialchars($juego->_categoria) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio ($)</label>
                        <input type="number" name="nmPrecio" class="form-control" step="0.01" value="<?= htmlspecialchars($juego->_precio) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ruta de la Imagen</label>
                        <input type="text" name="nmImagen" class="form-control" value="<?= htmlspecialchars($juego->_imagen) ?>" required>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="./" class="btn btn-outline-light">Cancelar</a>
                        <button type="submit" class="btn btn-warning">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>