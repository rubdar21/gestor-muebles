<?php
class Conexion {
    public static function conectar() {
        $host = getenv('MYSQLHOST') ?: 'localhost';
        $user = getenv('MYSQLUSER') ?: 'root';
        $pass = getenv('MYSQLPASSWORD') ?: '';
        $db   = getenv('MYSQLDATABASE') ?: 'carpinteria';
        $port = getenv('MYSQLPORT') ?: 3306;

        $conexion = mysqli_connect($host, $user, $pass, $db, (int)$port);
        if (mysqli_connect_errno()) {
            die("Error de conexión a la base de datos: " . mysqli_connect_error());
        }
        $conexion->set_charset("utf8");
        return $conexion;
    }
}
?>