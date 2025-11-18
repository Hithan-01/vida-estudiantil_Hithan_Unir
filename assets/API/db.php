<?php 
class Conexion extends mysqli {
    public $mostrarErrores = TRUE;
    public function __construct(){
        // parent::__construct('localhost', 'promusic', '9NaN0J6lUjKlJtW', 'promusic');
        parent::__construct('localhost','pruebasumadmin','PS%R]Ysy$*K|','pruebasumadmin');
        $this->connect_errno ? die('Error con la conexion') : $x = 'Conectado';
        unset($x);
    }
    public function recorrer($y){
        return mysqli_fetch_array($y);
    }
    public function rows($y){
        return mysqli_num_rows($y);
    }
}
function security() {
    if (isset($_COOKIE['system_name']) && isset($_COOKIE["system_token"])) {
        $db = new Conexion();
        $cad = "SELECT * FROM SYSTEM_USUARIOS WHERE ACTIVO = 'S' AND NOMBRE = '" . $_COOKIE['system_name'] . "' AND TOKEN = '" . $_COOKIE['system_token'] . "'";
        $sql = $db->query($cad);
        if ($db->rows($sql) > 0) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}
?>