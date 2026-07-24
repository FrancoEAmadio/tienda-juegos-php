<?php
include_once "./utiles.php";
if(sesion("iniciada")->existe()){
    baseDatos("gamefy.db")->actuar(
        "INSERT INTO TJuegos (_nombre, _categoria, _precio, _imagen, _oferta, _idUsuario) VALUES (?, ?, ?, ?, 0, ?)",
        $post->nmNombre,
        $post->nmCategoria,
        $post->nmPrecio,
        $post->nmImagen,
        sesion("idUsuario")->valor
    );
}
header("Location: ./");
?>