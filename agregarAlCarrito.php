<?php
include_once "./utiles.php";
if(sesion("iniciada")->existe() && isset($get->idJuego)){
    $idUsuario = sesion("idUsuario")->valor;
    $idJuego = $get->idJuego;

    $existe = baseDatos("gamefy.db")->recuperar("SELECT * FROM TCarrito WHERE _idUsuario = ? AND _idJuego = ?", $idUsuario, $idJuego);

    if($existe->cantidad > 0) {
        baseDatos("gamefy.db")->actuar("UPDATE TCarrito SET _cantidad = _cantidad + 1 WHERE _idUsuario = ? AND _idJuego = ?", $idUsuario, $idJuego);
    } else {
        baseDatos("gamefy.db")->actuar("INSERT INTO TCarrito (_idUsuario, _idJuego, _cantidad) VALUES (?, ?, 1)", $idUsuario, $idJuego);
    }
}
?>