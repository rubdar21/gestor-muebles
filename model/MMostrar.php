<?php
if (!isset($conexion)) {
    require_once __DIR__ . '/../config/Cconexion.php';
    $conexion = Conexion::conectar();
}

function renderMostrarTrabajos($conexion) {
    $sql = "SELECT t.id_trabajo, t.fecha_trabajo, t.estado, t.id_cliente, t.id_mueble, c.nombre as cliente, m.nombre_mueble as mueble, m.precio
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
        echo '<div class="empty-state-container" style="padding: 20px;"><p style="margin-bottom: 0;">No existen trabajos registrados.</p></div>';
    } else {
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
    }
}

function renderMostrarClientes($conexion) {
    $sql = "SELECT * FROM clientes ORDER BY id_cliente DESC";
    $result = mysqli_query($conexion, $sql);
    $clientes = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $clientes[] = $row;
        }
    }
    
    if (count($clientes) === 0) {
        echo '<div class="empty-state-container"><svg class="empty-state-ill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg><h4>No hay clientes registrados</h4><p>No se han encontrado registros en la base de datos de clientes.</p></div>';
    } else {
        echo '<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th></tr></thead><tbody>';
        foreach ($clientes as $c) {
            echo '<tr><td>#' . htmlspecialchars($c['id_cliente'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($c['telefono'], ENT_QUOTES, 'UTF-8') . '</td></tr>';
        }
        echo '</tbody></table></div>';
    }
}

function renderMostrarMuebles($conexion) {
    $sql = "SELECT * FROM muebles ORDER BY id_mueble DESC";
    $result = mysqli_query($conexion, $sql);
    $muebles = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $muebles[] = $row;
        }
    }
    
    if (count($muebles) === 0) {
        echo '<div class="empty-state-container"><svg class="empty-state-ill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg><h4>Catálogo vacío</h4><p>No hay modelos de muebles cargados en el inventario actual.</p></div>';
    } else {
        echo '<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Mueble</th><th>Material</th><th>Precio</th></tr></thead><tbody>';
        foreach ($muebles as $m) {
            echo '<tr><td>#' . htmlspecialchars($m['id_mueble'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($m['nombre_mueble'], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($m['material'], ENT_QUOTES, 'UTF-8') . '</td><td>$' . htmlspecialchars(number_format($m['precio'], 2), ENT_QUOTES, 'UTF-8') . '</td></tr>';
        }
        echo '</tbody></table></div>';
    }
}
?>
