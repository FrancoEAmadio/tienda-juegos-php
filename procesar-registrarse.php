<?php 
include_once "./utiles.php";

$username = $post->nmUsername;
$password = $post->nmPassword;

// 6. Validación de usuario existente
$existe = baseDatos("gamefy.db")->recuperar("SELECT * FROM TUsuarios WHERE _username = ?", $username);

if($existe->cantidad > 0) {
    sesion("error")->cambiar("El nombre de usuario ya está en uso.");
} else {
    // 3. Hashear contraseña
    $hash = password_hash($password, PASSWORD_DEFAULT);
    baseDatos("gamefy.db")->actuar(
        "INSERT INTO TUsuarios (_username, _password) VALUES (?, ?)",
        $username, 
        $hash
    );
}

header("Location: ./");
?>