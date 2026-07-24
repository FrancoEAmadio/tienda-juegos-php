<?php
include_once "./utiles.php";
if(sesion("iniciada")->existe()){
    baseDatos("gamefy.db")->actuar("DELETE FROM TCarrito WHERE _idUsuario = ?", sesion("idUsuario")->valor);
}
?>