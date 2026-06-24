<?php
class Conexion {
    public static function conectar() {
        $conexion = mysqli_connect('localhost', 'root', '', 'carpinteria');
        if (mysqli_connect_errno()) {
            die("Error de conexión a la base de datos: " . mysqli_connect_error());
        }
        $conexion->set_charset("utf8");
        return $conexion;
    }
}
?>