<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($conexion)) {
    require_once __DIR__ . '/../config/Cconexion.php';
    $conexion = Conexion::conectar();
}

// FUNCIONES DE RENDERIZACIÓN PARA LA VISTA ELIMINAR
function renderEliminarTrabajos($conexion) {
    $sql = "SELECT t.id_trabajo, t.fecha_trabajo, t.estado, c.nombre as cliente, m.nombre_mueble as mueble
            FROM trabajos t
            INNER JOIN clientes c ON t.id_cliente = c.id_cliente
            INNER JOIN muebles m ON t.id_mueble = m.id_mueble
            ORDER BY t.id_trabajo DESC";
    $result = mysqli_query($conexion, $sql);
    $trabajos = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $trabajos[] = $row;
        }
    }

    if (count($trabajos) === 0) {
        echo '<div class="empty-state-container" style="padding: 20px;"><p style="margin-bottom: 0;">No existen trabajos para eliminar.</p></div>';
    } else {
        echo '<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Fecha</th><th>Estado</th><th>Cliente</th><th>Mueble</th><th>Acción</th></tr></thead><tbody>';
        foreach ($trabajos as $t) {
            $badge = ($t['estado'] == 'Pendiente') ? 'pendiente' : (($t['estado'] == 'Finalizado') ? 'finalizado' : 'progreso');
            echo '<tr>';
            echo '<td>#' . htmlspecialchars($t['id_trabajo'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($t['fecha_trabajo'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td><span class="badge badge-' . $badge . '">' . htmlspecialchars($t['estado'], ENT_QUOTES, 'UTF-8') . '</span></td>';
            echo '<td>' . htmlspecialchars($t['cliente'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($t['mueble'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td><a href="#" onclick="customConfirmDelete(\'/PROYECTO_MUEBLES/controller/opciones.php?opc=eliminar&del_trabajo=' . $t['id_trabajo'] . '\', \'trabajo\'); return false;" class="btn btn-sm btn-danger">🗑️</a></td>';
            echo '</tr>';
        }
        echo '</tbody></table></div>';
    }
}

function renderEliminarMuebles($conexion) {
    $sql = "SELECT * FROM muebles ORDER BY id_mueble DESC";
    $result = mysqli_query($conexion, $sql);
    $muebles = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $muebles[] = $row;
        }
    }

    if (count($muebles) === 0) {
        echo '<div class="empty-state-container" style="padding: 20px;"><p style="margin-bottom: 0;">No existen muebles para eliminar.</p></div>';
    } else {
        echo '<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Mueble</th><th>Material</th><th>Precio</th><th>Acción</th></tr></thead><tbody>';
        foreach ($muebles as $m) {
            echo '<tr><td>#' . htmlspecialchars($m['id_mueble'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($m['nombre_mueble'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($m['material'], ENT_QUOTES, 'UTF-8') . '</td><td>$' . htmlspecialchars(number_format($m['precio'], 2), ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td><a href="#" onclick="customConfirmDelete(\'/PROYECTO_MUEBLES/controller/opciones.php?opc=eliminar&del_mueble=' . $m['id_mueble'] . '\', \'mueble\'); return false;" class="btn btn-sm btn-danger">🗑️</a></td></tr>';
        }
        echo '</tbody></table></div>';
    }
}

function renderEliminarClientes($conexion) {
    $sql = "SELECT * FROM clientes ORDER BY id_cliente DESC";
    $result = mysqli_query($conexion, $sql);
    $clientes = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $clientes[] = $row;
        }
    }

    if (count($clientes) === 0) {
        echo '<div class="empty-state-container" style="padding: 20px;"><p style="margin-bottom: 0;">No existen clientes para eliminar.</p></div>';
    } else {
        echo '<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Acción</th></tr></thead><tbody>';
        foreach ($clientes as $c) {
            echo '<tr><td>#' . htmlspecialchars($c['id_cliente'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($c['telefono'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td><a href="#" onclick="customConfirmDelete(\'/PROYECTO_MUEBLES/controller/opciones.php?opc=eliminar&del_cliente=' . $c['id_cliente'] . '\', \'cliente\'); return false;" class="btn btn-sm btn-danger">🗑️</a></td></tr>';
        }
        echo '</tbody></table></div>';
    }
}

// PROCESAMIENTO DE DISPARADORES DE ELIMINACIÓN
if (isset($_GET['opc']) && $_GET['opc'] === 'eliminar') {
    $rol = $_SESSION['rol'] ?? '';
    if ($rol !== 'administrador') {
        die("Acceso denegado.");
    }
    $redirect = '/PROYECTO_MUEBLES/controller/opciones.php?opc=3';

    try {
        if (isset($_GET['del_trabajo'])) {
            $id = $_GET['del_trabajo'];
            if (!is_numeric($id)) throw new Exception('ID de trabajo inválido.');

            // Validar existencia
            $sql_check = "SELECT COUNT(*) as total FROM trabajos WHERE id_trabajo = ?";
            $stmt = mysqli_prepare($conexion, $sql_check);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $res_check = mysqli_stmt_get_result($stmt);
            $row_check = mysqli_fetch_assoc($res_check);
            mysqli_stmt_close($stmt);
            if ($row_check['total'] == 0) throw new Exception('El trabajo seleccionado no existe.');

            $sql = "DELETE FROM trabajos WHERE id_trabajo = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $res = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if (!$res) throw new Exception('No se pudo eliminar el trabajo.');
        } elseif (isset($_GET['del_mueble'])) {
            $id = $_GET['del_mueble'];
            if (!is_numeric($id)) throw new Exception('ID de mueble inválido.');

            // Validar existencia
            $sql_check = "SELECT COUNT(*) as total FROM muebles WHERE id_mueble = ?";
            $stmt = mysqli_prepare($conexion, $sql_check);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $res_check = mysqli_stmt_get_result($stmt);
            $row_check = mysqli_fetch_assoc($res_check);
            mysqli_stmt_close($stmt);
            if ($row_check['total'] == 0) throw new Exception('El mueble seleccionado no existe.');

            // Validar relación de clave foránea
            $sql_fk = "SELECT COUNT(*) as total FROM trabajos WHERE id_mueble = ?";
            $stmt = mysqli_prepare($conexion, $sql_fk);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $res_fk = mysqli_stmt_get_result($stmt);
            $row_fk = mysqli_fetch_assoc($res_fk);
            mysqli_stmt_close($stmt);
            if ($row_fk['total'] > 0) throw new Exception('No es posible eliminar este mueble porque tiene trabajos activos asociados.');

            $sql = "DELETE FROM muebles WHERE id_mueble = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $res = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if (!$res) throw new Exception('No se pudo eliminar el mueble.');
        } elseif (isset($_GET['del_cliente'])) {
            $id = $_GET['del_cliente'];
            if (!is_numeric($id)) throw new Exception('ID de cliente inválido.');

            // Validar existencia
            $sql_check = "SELECT COUNT(*) as total FROM clientes WHERE id_cliente = ?";
            $stmt = mysqli_prepare($conexion, $sql_check);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $res_check = mysqli_stmt_get_result($stmt);
            $row_check = mysqli_fetch_assoc($res_check);
            mysqli_stmt_close($stmt);
            if ($row_check['total'] == 0) throw new Exception('El cliente seleccionado no existe.');

            // Validar relación de clave foránea
            $sql_fk = "SELECT COUNT(*) as total FROM trabajos WHERE id_cliente = ?";
            $stmt = mysqli_prepare($conexion, $sql_fk);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $res_fk = mysqli_stmt_get_result($stmt);
            $row_fk = mysqli_fetch_assoc($res_fk);
            mysqli_stmt_close($stmt);
            if ($row_fk['total'] > 0) throw new Exception('No es posible eliminar este cliente porque tiene trabajos activos asociados.');

            $sql = "DELETE FROM clientes WHERE id_cliente = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $res = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if (!$res) throw new Exception('No se pudo eliminar el cliente.');
        } elseif (isset($_GET['del_usuario'])) {
            $id = $_GET['del_usuario'];
            if (!is_numeric($id)) throw new Exception('ID de usuario inválido.');

            // Obtener rol
            $sql_user = "SELECT rol FROM usuarios WHERE id = ?";
            $stmt = mysqli_prepare($conexion, $sql_user);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $res_user = mysqli_stmt_get_result($stmt);
            $user_row = mysqli_fetch_assoc($res_user);
            mysqli_stmt_close($stmt);
            if (!$user_row) throw new Exception('El usuario seleccionado no existe.');

            if ($user_row['rol'] === 'administrador') {
                $sql_cnt = "SELECT COUNT(*) as total FROM usuarios WHERE rol = 'administrador'";
                $res_cnt = mysqli_query($conexion, $sql_cnt);
                $row_cnt = mysqli_fetch_assoc($res_cnt);
                if ($row_cnt['total'] <= 1) {
                    throw new Exception('No se permite eliminar el último administrador del sistema.');
                }
            }

            $sql = "DELETE FROM usuarios WHERE id = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $res = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if (!$res) throw new Exception('No se pudo eliminar el usuario.');
        } else {
            throw new Exception('Operación de eliminación no especificada.');
        }

        header('Location: ' . $redirect . '&msg=success');
        exit;
    } catch (Exception $e) {
        header('Location: ' . $redirect . '&error=' . urlencode($e->getMessage()));
        exit;
    }
}
?>
