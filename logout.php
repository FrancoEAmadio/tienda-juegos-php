<?php
include_once "./utiles.php";
sesion("iniciada")->borrar();
sesion("idUsuario")->borrar();
sesion("username")->borrar();
header("Location: ./");
?>

<?php
session_start();
session_destroy(); // Destruye toda la información de la sesión
header("Location: ./");
exit;
?>