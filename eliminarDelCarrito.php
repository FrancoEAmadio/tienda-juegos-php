<?php
include_once "./utiles.php";
if(sesion("iniciada")->existe() && isset($get->idJuego)){
    baseDatos("gamefy.db")->actuar("DELETE FROM TCarrito WHERE _idUsuario = ? AND _idJuego = ?", sesion("idUsuario")->valor, $get->idJuego);
}
?>