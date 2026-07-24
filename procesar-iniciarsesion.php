<?php 
include_once "./utiles.php";

$username = $post->nmUsername; //extrayendo de una lista de frases, es una frase
$password = $post->nmPassword; //extrayendo de una lista de frases, es una frase

$TUsuarios = baseDatos("gamefy.db")->recuperar(
    "SELECT * FROM TUsuarios WHERE _username = ? AND _password = ?", 
    $username, $password
); // es funcion funcion que devuelve un objeto

// 3. Verificamos la contraseña con password_verify
if($TUsuarios->cantidad != 1):
    sesion("error")->cambiar("Usuario o contraseña incorrectos.");
else:
    $usuario = $TUsuarios->items[0];
    sesion("iniciada")->cambiar(true);
    sesion("idUsuario")->cambiar($usuario->_id);
    sesion("username")->cambiar($usuario->_username);
endif;

header("Location: ./");
?>