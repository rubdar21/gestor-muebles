<?php
if (!isset($conexion)) {
    require_once __DIR__ . '/../config/Cconexion.php';
    $conexion = Conexion::conectar();
}

function renderBuscarClientes($conexion) {
    $q = trim($_GET['q'] ?? '');
    $tipo_busqueda = $_GET['tipo_busqueda'] ?? 'cliente';

    if (isset($_GET['q']) && $tipo_busqueda === 'cliente') {
        if ($q === '') {
            echo '<div class="alert alert-warning bg-warning-glow border-warning text-warning mb-4 p-3" style="border-radius: 10px;">⚠️ Escribe un término para buscar.</div>';
        } else {
            $sql = "SELECT * FROM clientes WHERE id_cliente = ? OR nombre LIKE ? OR telefono LIKE ?";
            $stmt = mysqli_prepare($conexion, $sql);
            $id = is_numeric($q) ? intval($q) : 0;
            $likeQuery = "%" . $q . "%";
            mysqli_stmt_bind_param($stmt, "iss", $id, $likeQuery, $likeQuery);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $clientes = [];
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $clientes[] = $row;
                }
            }
            mysqli_stmt_close($stmt);

            echo '<h3 class="mb-3" style="font-size: 1.15rem; color: var(--text-muted);">Resultados para: &quot;' . htmlspecialchars($q, ENT_QUOTES, 'UTF-8') . '&quot;</h3>';
            if (count($clientes) > 0) {
                echo '<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th></tr></thead><tbody>';
                foreach ($clientes as $c) {
                    echo '<tr><td>#' . htmlspecialchars($c['id_cliente'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($c['telefono'], ENT_QUOTES, 'UTF-8') . '</td></tr>';
                }
                echo '</tbody></table></div>';
            } else {
                echo '<div class="empty-state-container" style="padding: 40px 20px; border: 1px dashed var(--steel-border); border-radius: 12px; margin-top: 15px;"><svg class="empty-state-ill" style="width: 70px; height: 70px; margin-bottom: 16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg><h4>Sin resultados</h4><p style="margin-bottom: 0;">No pudimos encontrar ningún cliente con ese término. Intenta con otro ID, nombre o teléfono.</p></div>';
            }
        }
    }
}

function renderBuscarTrabajos($conexion) {
    $q = trim($_GET['q'] ?? '');
    $tipo_busqueda = $_GET['tipo_busqueda'] ?? 'cliente';

    if (isset($_GET['q']) && $tipo_busqueda === 'trabajo') {
        if ($q === '') {
            echo '<div class="alert alert-warning bg-warning-glow border-warning text-warning mb-4 p-3" style="border-radius: 10px;">⚠️ Escribe un término para buscar.</div>';
        } else {
            $sql = "SELECT t.id_trabajo, t.fecha_trabajo, t.estado, t.id_cliente, t.id_mueble, c.nombre as cliente, m.nombre_mueble as mueble, m.precio
                    FROM trabajos t
                    INNER JOIN clientes c ON t.id_cliente = c.id_cliente
                    INNER JOIN muebles m ON t.id_mueble = m.id_mueble
                    WHERE t.id_trabajo = ? 
                       OR t.estado LIKE ? 
                       OR t.fecha_trabajo LIKE ?
                       OR c.nombre LIKE ?
                       OR m.nombre_mueble LIKE ?
                    ORDER BY t.id_trabajo DESC";
            $stmt = mysqli_prepare($conexion, $sql);
            $id = is_numeric($q) ? intval($q) : 0;
            $likeQuery = "%" . $q . "%";
            mysqli_stmt_bind_param($stmt, "issss", $id, $likeQuery, $likeQuery, $likeQuery, $likeQuery);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $trabajos = [];
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $trabajos[] = $row;
                }
            }
            mysqli_stmt_close($stmt);

            echo '<h3 class="mb-3" style="font-size: 1.15rem; color: var(--text-muted);">Resultados para: &quot;' . htmlspecialchars($q, ENT_QUOTES, 'UTF-8') . '&quot;</h3>';
            if (count($trabajos) > 0) {
                echo '<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Fecha</th><th>Estado</th><th>Cliente</th><th>Mueble</th></tr></thead><tbody>';
                foreach ($trabajos as $t) {
                    $badge = ($t['estado'] == 'Pendiente') ? 'pendiente' : (($t['estado'] == 'Finalizado') ? 'finalizado' : 'progreso');
                    echo '<tr>';
                    echo '<td>#' . htmlspecialchars($t['id_trabajo'], ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td>' . htmlspecialchars($t['fecha_trabajo'], ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td><span class="badge badge-' . $badge . '">' . htmlspecialchars($t['estado'], ENT_QUOTES, 'UTF-8') . '</span></td>';
                    echo '<td>' . htmlspecialchars($t['cliente'], ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td>' . htmlspecialchars($t['mueble'], ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table></div>';
            } else {
                echo '<div class="empty-state-container" style="padding: 40px 20px; border: 1px dashed var(--steel-border); border-radius: 12px; margin-top: 15px;"><svg class="empty-state-ill" style="width: 70px; height: 70px; margin-bottom: 16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg><h4>Sin resultados</h4><p style="margin-bottom: 0;">No pudimos encontrar ningún trabajo con ese término. Intenta con otro ID, estado, fecha o cliente.</p></div>';
            }
        }
    }
}

function renderBuscarMuebles($conexion) {
    $q = trim($_GET['q'] ?? '');
    $tipo_busqueda = $_GET['tipo_busqueda'] ?? 'cliente';

    if (isset($_GET['q']) && $tipo_busqueda === 'mueble') {
        if ($q === '') {
            echo '<div class="alert alert-warning bg-warning-glow border-warning text-warning mb-4 p-3" style="border-radius: 10px;">⚠️ Escribe un término para buscar.</div>';
        } else {
            $sql = "SELECT * FROM muebles WHERE id_mueble = ? OR nombre_mueble LIKE ? OR material LIKE ? ORDER BY id_mueble DESC";
            $stmt = mysqli_prepare($conexion, $sql);
            $id = is_numeric($q) ? intval($q) : 0;
            $likeQuery = "%" . $q . "%";
            mysqli_stmt_bind_param($stmt, "iss", $id, $likeQuery, $likeQuery);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $muebles = [];
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $muebles[] = $row;
                }
            }
            mysqli_stmt_close($stmt);

            echo '<h3 class="mb-3" style="font-size: 1.15rem; color: var(--text-muted);">Resultados para: &quot;' . htmlspecialchars($q, ENT_QUOTES, 'UTF-8') . '&quot;</h3>';
            if (count($muebles) > 0) {
                echo '<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Mueble</th><th>Material</th><th>Precio</th></tr></thead><tbody>';
                foreach ($muebles as $m) {
                    echo '<tr><td>#' . htmlspecialchars($m['id_mueble'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($m['nombre_mueble'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($m['material'], ENT_QUOTES, 'UTF-8') . '</td><td>$' . htmlspecialchars(number_format($m['precio'], 2), ENT_QUOTES, 'UTF-8') . '</td></tr>';
                }
                echo '</tbody></table></div>';
            } else {
                echo '<div class="empty-state-container" style="padding: 40px 20px; border: 1px dashed var(--steel-border); border-radius: 12px; margin-top: 15px;"><svg class="empty-state-ill" style="width: 70px; height: 70px; margin-bottom: 16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg><h4>Sin resultados</h4><p style="margin-bottom: 0;">No pudimos encontrar ningún mueble con ese término. Intenta con otro ID, nombre o material.</p></div>';
            }
        }
    }
}
?>
