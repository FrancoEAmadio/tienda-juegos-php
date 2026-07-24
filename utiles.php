
<?php
session_start();
$sesion = (object)$_SESSION;
$get = (object)$_GET;
$post = (object)$_POST;

class BaseDatos {
    public $objeto;
    public $archivo;
    
    function __construct($dadoNombreArchivo) {
        $this->objeto = new PDO("sqlite:$dadoNombreArchivo");
        $this->archivo = $dadoNombreArchivo;
        $this->crearTablas();
        return $this;
    }

    function crearTablas() {
        $this->objeto->exec("CREATE TABLE IF NOT EXISTS TUsuarios (_id INTEGER PRIMARY KEY AUTOINCREMENT, _username TEXT NOT NULL, _password TEXT NOT NULL)");
        $this->objeto->exec("CREATE TABLE IF NOT EXISTS TJuegos (_id INTEGER PRIMARY KEY AUTOINCREMENT, _nombre TEXT, _imagen TEXT, _descripcion TEXT, _categoria TEXT, _precio REAL, _oferta INTEGER, _idUsuario INTEGER)");
        // 1. Nueva tabla para el carrito persistente
        $this->objeto->exec("CREATE TABLE IF NOT EXISTS TCarrito (_id INTEGER PRIMARY KEY AUTOINCREMENT, _idUsuario INTEGER, _idJuego INTEGER, _cantidad INTEGER)");

        $intento = $this->objeto->query("SELECT COUNT(*) FROM TJuegos");
        if ($intento && $intento->fetchColumn() == 0) {
            // 3. Hasheamos la contraseña del admin por defecto
            $hashAdmin = password_hash('1234', PASSWORD_DEFAULT);
            $this->objeto->exec("INSERT INTO TUsuarios (_username, _password) VALUES ('admin', '$hashAdmin')");

            $juegos = [
                ['League of Legends', '/gamefy/images/leage-of-legends.jpg', 'MOBA de Riot Games.', 'MOBA', 0, 0],
                ['Counter Strike 2', '/gamefy/images/counter-strike-2.jpg', 'Shooter táctico de Valve.', 'Shooter', 0, 0],
                ['Diablo IV', '/gamefy/images/diablo-iv.jpg', 'Action RPG de Blizzard.', 'ARPG', 70000, 0],
                ['Teamfight Tactics', '/gamefy/images/teamfight-tactics.jpg', 'Auto battler.', 'Estrategia', 0, 0],
                ['Forza Horizon 6', '/gamefy/images/forza-horizon6.jpg', 'Juego de carreras.', 'Carreras', 50000, 0],
                ['Crusader Kings III', '/gamefy/images/crusader-kings-III.jpg', 'Gran estrategia medieval.', 'Estrategia', 35000, 0],
                ['Pacific Drive', '/gamefy/images/pacific-drive.jpg', 'Supervivencia al volante.', 'Supervivencia', 20000, 0],
                ['Star Wars Battlefront II', '/gamefy/images/sw-bf.jpg', 'Shooter galáctico.', 'Shooter', 40000, 1],
                ['Phasmophobia', '/gamefy/images/phasmophobia.jpg', 'Terror cooperativo.', 'Terror', 10000, 0],
                ['Skyrim', '/gamefy/images/skyrim.jpg', 'RPG de mundo abierto.', 'RPG', 25000, 1]
            ];
            foreach ($juegos as $j) {
                $this->objeto->exec("INSERT INTO TJuegos (_nombre, _imagen, _descripcion, _categoria, _precio, _oferta, _idUsuario) VALUES ('{$j[0]}', '{$j[1]}', '{$j[2]}', '{$j[3]}', {$j[4]}, {$j[5]}, 1)");
            }
        }
    }

    // 2. Inyección SQL: Prepared statements con placeholders "?"
    function recuperar($dadaReglaSQL, ...$datos) {
        $stmt = $this->objeto->prepare($dadaReglaSQL);
        $intento = $stmt->execute($datos);
        if(!$intento):
            $error = $stmt->errorInfo()[2];
            $items = [];
        else:
            $error = false;
            $items = $stmt->fetchAll(PDO::FETCH_OBJ);
        endif;
        return (object)[ "error" => $error, "items" => $items, "cantidad" => count($items), "sql" => $dadaReglaSQL ];
    }

    function actuar($dadaReglaSQL, ...$datos) {
        $stmt = $this->objeto->prepare($dadaReglaSQL);
        $intento = $stmt->execute($datos);
        if(!$intento):
            $error = $stmt->errorInfo()[2];
        else:
            $error = false;
        endif;
        return (object)[ "error" => $error, "cantidad" => !$error ? $stmt->rowCount() : 0, "sql" => $dadaReglaSQL ];
    }
}

function baseDatos($archivo) { return new BaseDatos($archivo); }

class Sesion {
    public $dato = "";
    public $valor = "";
    public function __construct($clave) {
        $this->dato = $clave;
        if(isset($_SESSION[$clave])): $this->valor = $_SESSION[$clave]; endif;
        return $this;
    }
    public function cambiar($nuevoValor) {
        $_SESSION[$this->dato] = $nuevoValor;
        return $this;
    }
    public function borrar() { unset($_SESSION[$this->dato]); return $this; }
    public function existe() { return isset($_SESSION[$this->dato]); }
}
function sesion($clave) { return new Sesion($clave); }
?>