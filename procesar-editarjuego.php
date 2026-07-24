<?php
include_once "./utiles.php";
if(sesion("iniciada")->existe() && isset($post->idJuego)){
    baseDatos("gamefy.db")->actuar(
        "UPDATE TJuegos SET _nombre = ?, _categoria = ?, _precio = ?, _imagen = ? WHERE _id = ? AND _idUsuario = ?",
        $post->nmNombre,
        $post->nmCategoria,
        $post->nmPrecio,
        $post->nmImagen,
        $post->idJuego,
        sesion("idUsuario")->valor
    );
}
header("Location: ./");
?>