<article class="card" style="width: 18rem; background: #1a1a2e; color: white;">
    <img src="<?= htmlspecialchars($cadaJuego->_imagen) ?>" class="card-img-top" alt="juego">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title"><?= htmlspecialchars($cadaJuego->_nombre) ?></h5>
        <p class=" small mb-1"><?= htmlspecialchars($cadaJuego->_categoria) ?></p>
        
        <?php if($cadaJuego->_oferta == 1): ?>
            <span class="badge bg-danger mb-2">Oferta</span>
            <div>
                <s class="">$<?= $cadaJuego->_precio ?></s> <!--lo que esta dentro se s  se tacha-->
                <strong class="text-success fs-5"> $<?= $cadaJuego->_precio * 0.9 ?></strong>
            </div>
            <?php $precioParaCarrito = $cadaJuego->_precio * 0.9; ?>
        <?php else: ?>
            <div class="fs-5 mt-4">$<?= $cadaJuego->_precio ?></div>
            <?php $precioParaCarrito = $cadaJuego->_precio; ?>
        <?php endif; ?>

        <a href="ver-juego.php?id=<?= $cadaJuego->_id ?>" class="btn btn-outline-info w-100 mt-3 mb-2">Ver Detalle</a>

        <button class="btn btn-primary w-100 mt-auto" onclick="agregarAlPedido(<?= $cadaJuego->_id ?>, '<?= addslashes($cadaJuego->_nombre) ?>', <?= $precioParaCarrito ?>)">
            Agregar al carrito
        </button>

        <?php if(sesion("iniciada")->existe() && sesion("idUsuario")->valor == $cadaJuego->_idUsuario): ?>
            <div class="d-flex justify-content-between mt-2 gap-2">
                <a href="editar-juego.php?id=<?= $cadaJuego->_id ?>" class="btn btn-warning btn-sm w-50">Editar</a>
                <a href="procesar-eliminarjuego.php?id=<?= $cadaJuego->_id ?>" class="btn btn-danger btn-sm w-50" onclick="return confirm('¿Eliminar juego?');">Eliminar</a>
            </div>
        <?php endif; ?>
    </div>
</article>