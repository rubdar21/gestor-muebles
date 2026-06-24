<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($conexion)) {
    require_once __DIR__ . '/../config/Cconexion.php';
    $conexion = Conexion::conectar();
}

// FUNCIONES DE RENDERIZACIÓN DE TABLAS DE MODIFICACIÓN
function renderModificarTrabajos($conexion) {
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
        echo '<div class="empty-state-container" style="padding: 20px;"><p style="margin-bottom: 0;">No existen trabajos para modificar.</p></div>';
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
            echo '<td><a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=4&edit_trabajo=' . htmlspecialchars($t['id_trabajo'], ENT_QUOTES, 'UTF-8') . '" class="btn btn-sm btn-custom">🖊️</a></td>';
            echo '</tr>';
        }
        echo '</tbody></table></div>';
    }
}

function renderModificarMuebles($conexion) {
    $sql = "SELECT * FROM muebles ORDER BY id_mueble DESC";
    $result = mysqli_query($conexion, $sql);
    $muebles = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $muebles[] = $row;
        }
    }

    if (count($muebles) === 0) {
        echo '<div class="empty-state-container" style="padding: 20px;"><p style="margin-bottom: 0;">No existen muebles para modificar.</p></div>';
    } else {
        echo '<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Mueble</th><th>Material</th><th>Precio</th><th>Acción</th></tr></thead><tbody>';
        foreach ($muebles as $m) {
            echo '<tr><td>#' . htmlspecialchars($m['id_mueble'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($m['nombre_mueble'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($m['material'], ENT_QUOTES, 'UTF-8') . '</td><td>$' . htmlspecialchars(number_format($m['precio'], 2), ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td><a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=4&edit_mueble=' . htmlspecialchars($m['id_mueble'], ENT_QUOTES, 'UTF-8') . '" class="btn btn-sm btn-custom">🖊️</a></td></tr>';
        }
        echo '</tbody></table></div>';
    }
}

function renderModificarClientes($conexion) {
    $sql = "SELECT * FROM clientes ORDER BY id_cliente DESC";
    $result = mysqli_query($conexion, $sql);
    $clientes = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $clientes[] = $row;
        }
    }

    if (count($clientes) === 0) {
        echo '<div class="empty-state-container" style="padding: 20px;"><p style="margin-bottom: 0;">No existen clientes para modificar.</p></div>';
    } else {
        echo '<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Acción</th></tr></thead><tbody>';
        foreach ($clientes as $c) {
            echo '<tr><td>#' . htmlspecialchars($c['id_cliente'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($c['telefono'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td><a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=4&edit_cliente=' . htmlspecialchars($c['id_cliente'], ENT_QUOTES, 'UTF-8') . '" class="btn btn-sm btn-custom">🖊️</a></td></tr>';
        }
        echo '</tbody></table></div>';
    }
}

// RENDERIZACIÓN PARA VENTANAS MODALES EMERGENTES
function renderModificarModal($conexion) {
    $edit_cliente_data = null;
    $edit_mueble_data  = null;
    $edit_trabajo_data = null;

    if (isset($_GET['edit_cliente']) && is_numeric($_GET['edit_cliente'])) {
        $sql = "SELECT * FROM clientes WHERE id_cliente = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $_GET['edit_cliente']);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_cliente_data = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
    if (isset($_GET['edit_mueble']) && is_numeric($_GET['edit_mueble'])) {
        $sql = "SELECT * FROM muebles WHERE id_mueble = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $_GET['edit_mueble']);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_mueble_data = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
    if (isset($_GET['edit_trabajo']) && is_numeric($_GET['edit_trabajo'])) {
        $sql = "SELECT * FROM trabajos WHERE id_trabajo = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $_GET['edit_trabajo']);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_trabajo_data = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }

    if ($edit_cliente_data) {
        ?>
        <div id="modal-edit-cliente" class="modal-overlay active">
            <div class="modal-container">
                <div class="modal-header">
                    <h5 class="modal-title">✎ Editar Cliente</h5>
                    <a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=4" class="modal-close-btn" style="text-decoration:none;">&times;</a>
                </div>
                <form method="POST" action="/PROYECTO_MUEBLES/controller/opciones.php?opc=modificar" id="form-edit-cliente">
                    <div class="modal-body">
                        <input type="hidden" name="tipo" value="cliente">
                        <input type="hidden" name="id_cliente" value="<?php echo htmlspecialchars($edit_cliente_data['id_cliente'], ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="redirect_to" value="/PROYECTO_MUEBLES/controller/opciones.php?opc=4">
                        <div class="form-floating">
                            <input type="text" id="edit_c_nombre" name="nombre" class="form-control" value="<?php echo htmlspecialchars($edit_cliente_data['nombre'], ENT_QUOTES, 'UTF-8'); ?>" placeholder=" " required>
                            <label for="edit_c_nombre">Nombre del Cliente</label>
                        </div>
                        <div class="form-floating">
                            <input type="text" id="edit_c_telefono" name="telefono" class="form-control" value="<?php echo htmlspecialchars($edit_cliente_data['telefono'], ENT_QUOTES, 'UTF-8'); ?>" placeholder=" " required>
                            <label for="edit_c_telefono">Teléfono de Contacto</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=4" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-custom">Actualizar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
        <?php
    } elseif ($edit_mueble_data) {
        ?>
        <div id="modal-edit-mueble" class="modal-overlay active">
            <div class="modal-container">
                <div class="modal-header">
                    <h5 class="modal-title">✎ Editar Mueble</h5>
                    <a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=4" class="modal-close-btn" style="text-decoration:none;">&times;</a>
                </div>
                <form method="POST" action="/PROYECTO_MUEBLES/controller/opciones.php?opc=modificar" id="form-edit-mueble">
                    <div class="modal-body">
                        <input type="hidden" name="tipo" value="mueble">
                        <input type="hidden" name="id_mueble" value="<?php echo htmlspecialchars($edit_mueble_data['id_mueble'], ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="redirect_to" value="/PROYECTO_MUEBLES/controller/opciones.php?opc=4">
                        <div class="form-floating">
                            <input type="text" id="edit_m_nombre" name="nombre_mueble" class="form-control" value="<?php echo htmlspecialchars($edit_mueble_data['nombre_mueble'], ENT_QUOTES, 'UTF-8'); ?>" placeholder=" " required>
                            <label for="edit_m_nombre">Nombre del Mueble</label>
                        </div>
                        <div class="form-floating">
                            <input type="text" id="edit_m_material" name="material" class="form-control" value="<?php echo htmlspecialchars($edit_mueble_data['material'], ENT_QUOTES, 'UTF-8'); ?>" placeholder=" " required>
                            <label for="edit_m_material">Material Utilizado</label>
                        </div>
                        <div class="form-floating">
                            <input type="number" step="0.01" id="edit_m_precio" name="precio" class="form-control" value="<?php echo htmlspecialchars($edit_mueble_data['precio'], ENT_QUOTES, 'UTF-8'); ?>" placeholder=" " required>
                            <label for="edit_m_precio">Precio ($)</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=4" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-custom">Actualizar Mueble</button>
                    </div>
                </form>
            </div>
        </div>
        <?php
    } elseif ($edit_trabajo_data) {
        $sql = "SELECT id_cliente, nombre FROM clientes ORDER BY nombre ASC";
        $res = mysqli_query($conexion, $sql);
        $clientes = mysqli_fetch_all($res, MYSQLI_ASSOC);

        $sql = "SELECT id_mueble, nombre_mueble FROM muebles ORDER BY nombre_mueble ASC";
        $res = mysqli_query($conexion, $sql);
        $muebles = mysqli_fetch_all($res, MYSQLI_ASSOC);

        $estados = ['Pendiente', 'En Progreso', 'Finalizado'];
        ?>
        <div id="modal-edit-trabajo" class="modal-overlay active">
            <div class="modal-container">
                <div class="modal-header">
                    <h5 class="modal-title">✎ Editar Trabajo</h5>
                    <a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=4" class="modal-close-btn" style="text-decoration:none;">&times;</a>
                </div>
                <form method="POST" action="/PROYECTO_MUEBLES/controller/opciones.php?opc=modificar" id="form-edit-trabajo">
                    <div class="modal-body">
                        <input type="hidden" name="tipo" value="trabajo">
                        <input type="hidden" name="id_trabajo" value="<?php echo htmlspecialchars($edit_trabajo_data['id_trabajo'], ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="redirect_to" value="/PROYECTO_MUEBLES/controller/opciones.php?opc=4">
                        <div class="form-floating">
                            <select id="edit_t_cliente" name="id_cliente" class="form-control" required>
                                <?php
                                foreach ($clientes as $c) {
                                    $selected = ($c['id_cliente'] == $edit_trabajo_data['id_cliente']) ? ' selected' : '';
                                    echo '<option value="' . htmlspecialchars($c['id_cliente'], ENT_QUOTES, 'UTF-8') . '"' . $selected . '>' . htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                                ?>
                            </select>
                            <label for="edit_t_cliente">Cliente</label>
                        </div>
                        <div class="form-floating">
                            <select id="edit_t_mueble" name="id_mueble" class="form-control" required>
                                <?php
                                foreach ($muebles as $m) {
                                    $selected = ($m['id_mueble'] == $edit_trabajo_data['id_mueble']) ? ' selected' : '';
                                    echo '<option value="' . htmlspecialchars($m['id_mueble'], ENT_QUOTES, 'UTF-8') . '"' . $selected . '>' . htmlspecialchars($m['nombre_mueble'], ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                                ?>
                            </select>
                            <label for="edit_t_mueble">Mueble</label>
                        </div>
                        <div class="form-floating">
                            <input type="date" id="edit_t_fecha" name="fecha_trabajo" class="form-control" value="<?php echo htmlspecialchars($edit_trabajo_data['fecha_trabajo'], ENT_QUOTES, 'UTF-8'); ?>" required placeholder=" ">
                            <label for="edit_t_fecha">Fecha de Trabajo</label>
                        </div>
                        <div class="form-floating">
                            <select id="edit_t_estado" name="estado" class="form-control">
                                <?php
                                foreach ($estados as $est) {
                                    $selected = ($est == $edit_trabajo_data['estado']) ? ' selected' : '';
                                    echo '<option value="' . htmlspecialchars($est, ENT_QUOTES, 'UTF-8') . '"' . $selected . '>' . htmlspecialchars($est, ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                                ?>
                            </select>
                            <label for="edit_t_estado">Estado</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=4" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-custom">Actualizar Trabajo</button>
                    </div>
                </form>
            </div>
        </div>
        <?php
    }
}

// PROCESAMIENTO POST DE ACTUALIZACIÓN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['opc']) && $_GET['opc'] === 'modificar') {
    $rol = $_SESSION['rol'] ?? '';
    if ($rol !== 'administrador') {
        die("Acceso denegado.");
    }

    $tipo     = $_POST['tipo'] ?? '';
    $redirect = $_POST['redirect_to'] ?? '/PROYECTO_MUEBLES/controller/opciones.php?opc=4';
    $sep      = (strpos($redirect, '?') !== false) ? '&' : '?';

    try {
        if ($tipo === 'cliente') {
            $id = $_POST['id_cliente'] ?? '';
            $nombre = trim($_POST['nombre'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $nombre = preg_replace('/\s+/', ' ', $nombre);

            if (!is_numeric($id)) throw new Exception('ID de cliente inválido.');

            if (strlen($nombre) < 3 || strlen($nombre) > 100 || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $nombre)) {
                throw new Exception('El nombre debe tener entre 3 y 100 caracteres y contener solo letras y espacios.');
            }

            if (!preg_match('/^0[0-9]{9}$/', $telefono)) {
                throw new Exception('El teléfono debe ser un celular válido de 10 dígitos (iniciando con 0).');
            }

            // Validar duplicado
            $sql_dup = "SELECT COUNT(*) as total FROM clientes WHERE nombre = ? AND telefono = ? AND id_cliente != ?";
            $stmt = mysqli_prepare($conexion, $sql_dup);
            mysqli_stmt_bind_param($stmt, "ssi", $nombre, $telefono, $id);
            mysqli_stmt_execute($stmt);
            $res_dup = mysqli_stmt_get_result($stmt);
            $row_dup = mysqli_fetch_assoc($res_dup);
            mysqli_stmt_close($stmt);
            if ($row_dup['total'] > 0) throw new Exception('Ya existe otro cliente registrado con esos mismos datos.');

            $sql = "UPDATE clientes SET nombre = ?, telefono = ? WHERE id_cliente = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "ssi", $nombre, $telefono, $id);
            $res = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if (!$res) throw new Exception('Error al actualizar el cliente.');
        } elseif ($tipo === 'mueble') {
            $id = $_POST['id_mueble'] ?? '';
            $nombre = trim($_POST['nombre_mueble'] ?? '');
            $material = trim($_POST['material'] ?? '');
            $precio = trim($_POST['precio'] ?? '');

            if (!is_numeric($id)) throw new Exception('ID de mueble inválido.');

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
            $sql_dup = "SELECT COUNT(*) as total FROM muebles WHERE nombre_mueble = ? AND material = ? AND precio = ? AND id_mueble != ?";
            $stmt = mysqli_prepare($conexion, $sql_dup);
            mysqli_stmt_bind_param($stmt, "ssdi", $nombre, $material, $precio, $id);
            mysqli_stmt_execute($stmt);
            $res_dup = mysqli_stmt_get_result($stmt);
            $row_dup = mysqli_fetch_assoc($res_dup);
            mysqli_stmt_close($stmt);
            if ($row_dup['total'] > 0) throw new Exception('Ya existe otro mueble en el catálogo con esos mismos datos.');

            $sql = "UPDATE muebles SET nombre_mueble = ?, material = ?, precio = ? WHERE id_mueble = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "ssdi", $nombre, $material, $precio, $id);
            $res = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if (!$res) throw new Exception('Error al actualizar el mueble.');
        } elseif ($tipo === 'trabajo') {
            $id = $_POST['id_trabajo'] ?? '';
            $fecha = $_POST['fecha_trabajo'] ?? '';
            $estado = $_POST['estado'] ?? '';
            $id_cliente = $_POST['id_cliente'] ?? '';
            $id_mueble = $_POST['id_mueble'] ?? '';

            if (!is_numeric($id)) throw new Exception('ID de trabajo inválido.');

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

            $sql = "UPDATE trabajos SET fecha_trabajo = ?, estado = ?, id_cliente = ?, id_mueble = ? WHERE id_trabajo = ?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "ssiii", $fecha, $estado, $id_cliente, $id_mueble, $id);
            $res = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if (!$res) throw new Exception('Error al actualizar el trabajo.');
        } else {
            throw new Exception('Tipo de modificación no válido.');
        }

        header('Location: ' . $redirect . $sep . 'msg=success');
        exit;
    } catch (Exception $e) {
        header('Location: ' . $redirect . $sep . 'error=' . urlencode($e->getMessage()));
        exit;
    }
}
?>
