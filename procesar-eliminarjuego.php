<?php
include_once "./utiles.php";
if(sesion("iniciada")->existe() && isset($get->id)){
    baseDatos("gamefy.db")->actuar(
        "DELETE FROM TJuegos WHERE _id = ? AND _idUsuario = ?",
        $get->id,
        sesion("idUsuario")->valor
    );
}
header("Location: ./");
?>