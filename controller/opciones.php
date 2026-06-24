<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$Oop = $_GET['opc'] ?? '';

// Redirigir a login si no hay sesión activa (excepto para la operación login)
if (!isset($_SESSION['user_id']) && $Oop !== 'login' && $Oop !== 'registrar') {
    header('Location: /PROYECTO_MUEBLES/controller/opciones.php?opc=login');
    exit;
}

require_once '../config/Cconexion.php';
$conexion = Conexion::conectar();
$rol = $_SESSION['rol'] ?? '';

switch ($Oop) {
    case 'login':
        include("../model/MLogin.php");
        include("../view/VLogin.html");
        break;

    case 'registrar':
        include("../model/MRegistrar.php");
        break;

    case 'logout':
        session_destroy();
        header('Location: /PROYECTO_MUEBLES/controller/opciones.php?opc=login');
        exit;

    case '11':
        if ($rol !== 'administrador') {
            die("Acceso denegado. Solo administradores pueden ingresar datos.");
        }
        include("../view/VIngresarCliente.html");
        break;

    case '12':
        if ($rol !== 'administrador') {
            die("Acceso denegado. Solo administradores pueden ingresar datos.");
        }
        include("../view/VIngresarMueble.html");
        break;

    case '13':
        if ($rol !== 'administrador') {
            die("Acceso denegado. Solo administradores pueden ingresar datos.");
        }
        include("../view/VIngresarTrabajo.html");
        break;

    case '2':
        include("../view/VMostrar.html");
        break;

    case '3':
        if ($rol !== 'administrador') {
            die("Acceso denegado. Solo administradores pueden eliminar datos.");
        }
        include("../view/VEliminar.html");
        break;

    case '4':
        if ($rol !== 'administrador') {
            die("Acceso denegado. Solo administradores pueden modificar datos.");
        }
        include("../view/VModificar.html");
        break;

    case '5':
        include("../view/VBuscar.html");
        break;

    case '6':
        if ($rol !== 'administrador') {
            die("Acceso denegado. Solo administradores pueden ver reportes.");
        }
        include("../view/VReportes.html");
        break;

    case '7':
        include("../view/VAyuda.html");
        break;

    case '8':
        if ($rol !== 'administrador') {
            die("Acceso denegado. Solo administradores pueden gestionar usuarios.");
        }
        include("../view/VUsuarios.html");
        break;

    case 'insertar_cliente':
        include("../model/MInsertar.php");
        break;

    case 'insertar_mueble':
        include("../model/MInsertar.php");
        break;

    case 'insertar_trabajo':
        include("../model/MInsertar.php");
        break;

    case 'modificar':
        include("../model/MModificar.php");
        break;

    case 'eliminar':
        include("../model/MEliminar.php");
        break;

    case 'generar_pdf':
        include("../model/MReportes.php");
        break;

    case 'cambiar_rol_usuario':
        if ($rol !== 'administrador') {
            $_SESSION['error'] = "Acceso denegado. Solo administradores pueden cambiar roles.";
            header('Location: /PROYECTO_MUEBLES/controller/opciones.php?opc=8');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once '../model/MUsuarios.php';
            try {
                $usuario_id = intval($_POST['usuario_id'] ?? 0);
                $nuevo_rol = trim($_POST['nuevo_rol'] ?? '');
                
                if ($usuario_id <= 0) {
                    throw new Exception("ID de usuario inválido.");
                }
                
                if (empty($nuevo_rol)) {
                    throw new Exception("Debes seleccionar un rol válido.");
                }
                
                ManejadorUsuarios::cambiarRolUsuario($conexion, $usuario_id, $nuevo_rol);
                $_SESSION['exito'] = "Rol del usuario actualizado correctamente.";
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }
        header('Location: /PROYECTO_MUEBLES/controller/opciones.php?opc=8');
        exit;

    default:
        echo "Opción no válida.";
        break;
}
?>
