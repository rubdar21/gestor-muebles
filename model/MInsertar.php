<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($conexion)) {
    require_once __DIR__ . '/../config/Cconexion.php';
    $conexion = Conexion::conectar();
}

// FUNCIONES DE RENDERIZACIÓN PARA SELECTS
function renderListarClientes($conexion) {
    $sql = "SELECT id_cliente, nombre FROM clientes ORDER BY nombre ASC";
    $result = mysqli_query($conexion, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . htmlspecialchars($row['id_cliente'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['nombre'], ENT_QUOTES, 'UTF-8') . '</option>';
        }
    }
}

function renderListarMuebles($conexion) {
    $sql = "SELECT id_mueble, nombre_mueble FROM muebles ORDER BY nombre_mueble ASC";
    $result = mysqli_query($conexion, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . htmlspecialchars($row['id_mueble'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['nombre_mueble'], ENT_QUOTES, 'UTF-8') . '</option>';
        }
    }
}

function renderListarEstados() {
    $estados = ['Pendiente', 'En Progreso', 'Finalizado'];
    foreach ($estados as $est) {
        echo '<option value="' . htmlspecialchars($est, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($est, ENT_QUOTES, 'UTF-8') . '</option>';
    }
}

// PROCESAMIENTO POST DE INSERCIONES
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    $action = $_GET['action'];
    $rol = $_SESSION['rol'] ?? '';

    if ($rol !== 'administrador') {
        die("Acceso denegado.");
    }

    $redirect = $_POST['redirect_to'] ?? '../index.php';
    $sep = (strpos($redirect, '?') !== false) ? '&' : '?';

    try {
        if ($action === 'insertar_cliente') {
            $nombre = trim($_POST['nombre'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $nombre = preg_replace('/\s+/', ' ', $nombre);

            if (strlen($nombre) < 3 || strlen($nombre) > 100 || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $nombre)) {
                throw new Exception('El nombre debe tener entre 3 y 100 caracteres y contener solo letras y espacios.');
            }

            if (!preg_match('/^0[0-9]{9}$/', $telefono)) {
                throw new Exception('El teléfono debe ser un celular válido de 10 dígitos (iniciando con 0).');
            }

            // Validar duplicado
            $sql_dup = "SELECT COUNT(*) as total FROM clientes WHERE nombre = ? AND telefono = ?";
            $stmt = mysqli_prepare($conexion, $sql_dup);
            mysqli_stmt_bind_param($stmt, "ss", $nombre, $telefono);
            mysqli_stmt_execute($stmt);
            $res_dup = mysqli_stmt_get_result($stmt);
            $row_dup = mysqli_fetch_assoc($res_dup);
            mysqli_stmt_close($stmt);
            if ($row_dup['total'] > 0) {
                throw new Exception('Ya existe un cliente registrado con ese nombre y teléfono.');
            }

            $sql = "INSERT INTO clientes (nombre, telefono) VALUES (?, ?)";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $nombre, $telefono);
            $res = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if (!$res) {
                throw new Exception('Error al registrar el cliente.');
            }
        } elseif ($action === 'insertar_mueble') {
            $nombre = trim($_POST['nombre_mueble'] ?? '');
            $material = trim($_POST['material'] ?? '');
            $precio = trim($_POST['precio'] ?? '');

            if (strlen($nombre) < 3 || strlen($nombre) > 100) {
                throw new Exception('El nombre del mueble debe tener entre 3 y 100 caracteres.');
            }

            if (strlen($material) < 3 || strlen($material) > 50) {
                throw new Exception('El material debe tener entre 3 y 50 caracteres.');
            }

            if (!is_numeric($precio) || !preg_match('/^\d+(\.\d{1,2})?$/', $precio) || $precio < 1.00 || $precio > 100000.00) {
                throw new Exception('El precio debe ser un número válido entre 1.00 y 100,000.00 con un máximo de 2 decimales.');
            }

            // Validar duplicado
            $sql_dup = "SELECT COUNT(*) as total FROM muebles WHERE nombre_mueble = ? AND material = ? AND precio = ?";
            $stmt = mysqli_prepare($conexion, $sql_dup);
            mysqli_stmt_bind_param($stmt, "ssd", $nombre, $material, $precio);
            mysqli_stmt_execute($stmt);
            $res_dup = mysqli_stmt_get_result($stmt);
            $row_dup = mysqli_fetch_assoc($res_dup);
            mysqli_stmt_close($stmt);
            if ($row_dup['total'] > 0) {
                throw new Exception('Ya existe este mueble en el catálogo con los mismos datos.');
            }

            $sql = "INSERT INTO muebles (nombre_mueble, material, precio) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "ssd", $nombre, $material, $precio);
            $res = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if (!$res) {
                throw new Exception('Error al registrar el mueble.');
            }
        } elseif ($action === 'insertar_trabajo') {
            $fecha = $_POST['fecha_trabajo'] ?? '';
            $estado = $_POST['estado'] ?? '';
            $id_cliente = $_POST['id_cliente'] ?? '';
            $id_mueble = $_POST['id_mueble'] ?? '';

            if (!is_numeric($id_cliente) || !is_numeric($id_mueble)) {
                throw new Exception('Debe seleccionar un cliente y mueble válidos.');
            }

            // Validar existencia
            $sql_c = "SELECT COUNT(*) as total FROM clientes WHERE id_cliente = ?";
            $stmt = mysqli_prepare($conexion, $sql_c);
            mysqli_stmt_bind_param($stmt, "i", $id_cliente);
            mysqli_stmt_execute($stmt);
            $res_c = mysqli_stmt_get_result($stmt);
            $row_c = mysqli_fetch_assoc($res_c);
            mysqli_stmt_close($stmt);

            $sql_m = "SELECT COUNT(*) as total FROM muebles WHERE id_mueble = ?";
            $stmt = mysqli_prepare($conexion, $sql_m);
            mysqli_stmt_bind_param($stmt, "i", $id_mueble);
            mysqli_stmt_execute($stmt);
            $res_m = mysqli_stmt_get_result($stmt);
            $row_m = mysqli_fetch_assoc($res_m);
            mysqli_stmt_close($stmt);

            if ($row_c['total'] === 0 || $row_m['total'] === 0) {
                throw new Exception('El cliente o mueble seleccionado no existe.');
            }

            $estados_validos = ['Pendiente', 'En Progreso', 'Finalizado'];
            if (!in_array($estado, $estados_validos)) {
                throw new Exception('El estado seleccionado no es válido.');
            }

            $anio_actual = (int)date('Y');
            $anio_min = $anio_actual - 5;
            $anio_max = $anio_actual + 2;

            $time = strtotime($fecha);
            if (!$time) {
                throw new Exception('Formato de fecha inválido.');
            }
            $anio_ingresado = (int)date('Y', $time);
            if ($anio_ingresado < $anio_min || $anio_ingresado > $anio_max) {
                throw new Exception("La fecha de trabajo debe estar entre los años {$anio_min} y {$anio_max}.");
            }

            $sql = "INSERT INTO trabajos (fecha_trabajo, estado, id_cliente, id_mueble) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "ssii", $fecha, $estado, $id_cliente, $id_mueble);
            $res = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if (!$res) {
                throw new Exception('Error al registrar el trabajo.');
            }
        } else {
            throw new Exception('Acción no soportada.');
        }

        header('Location: ' . $redirect . $sep . 'msg=success');
        exit;
    } catch (Exception $e) {
        header('Location: ' . $redirect . $sep . 'error=' . urlencode($e->getMessage()));
        exit;
    }
}
?>
