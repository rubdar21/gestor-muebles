<?php
// Mock variables
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['rol'] = 'administrador';
$_SESSION['username'] = 'admin';

include_once 'config/Cconexion.php';
$conexion = Conexion::conectar();
$rol = 'administrador';

$edit_cliente_data = null;
$edit_mueble_data = null;
$edit_trabajo_data = null;
$clientes = [];
$muebles = [];
$trabajos = [];

// Avoid session headers error
ob_start();
include 'view/VModificar.php';
$output = ob_get_clean();
echo "Execution completed successfully. Output length: " . strlen($output) . "\n";
?>
