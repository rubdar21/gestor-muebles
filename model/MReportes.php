<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($conexion)) {
    require_once __DIR__ . '/../config/Cconexion.php';
    $conexion = Conexion::conectar();
}

// FUNCIONES DE RECOLECCIÓN DE MÉTRICAS Y ESTADÍSTICAS
function obtenerContadoresGenerales($conexion) {
    $stats = [];
    
    $res = mysqli_query($conexion, "SELECT COUNT(*) as total FROM clientes");
    $stats['total_clientes'] = $res ? mysqli_fetch_assoc($res)['total'] : 0;
    
    $res = mysqli_query($conexion, "SELECT COUNT(*) as total FROM muebles");
    $stats['total_muebles'] = $res ? mysqli_fetch_assoc($res)['total'] : 0;
    
    $res = mysqli_query($conexion, "SELECT COUNT(*) as total FROM trabajos");
    $stats['total_trabajos'] = $res ? mysqli_fetch_assoc($res)['total'] : 0;
    
    return $stats;
}

function obtenerEstadisticasReporte1($conexion) {
    $stats = obtenerContadoresGenerales($conexion);
    
    $estados = [];
    $res = mysqli_query($conexion, "SELECT estado, COUNT(*) as total FROM trabajos GROUP BY estado");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $estados[$row['estado']] = (int)$row['total'];
        }
    }
    $stats['trabajos_por_estado'] = $estados;
    return $stats;
}

function obtenerEstadisticasReporte2($conexion) {
    $stats = [];
    
    $res = mysqli_query($conexion, "SELECT AVG(precio) as promedio FROM muebles");
    $stats['precio_promedio'] = $res ? (float)mysqli_fetch_assoc($res)['promedio'] : 0.0;
    
    $res = mysqli_query($conexion, "SELECT nombre_mueble, precio FROM muebles ORDER BY precio DESC LIMIT 1");
    $stats['mueble_mas_caro'] = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : ['nombre_mueble' => 'N/A', 'precio' => 0.0];
    
    $res = mysqli_query($conexion, "SELECT nombre_mueble, precio FROM muebles ORDER BY precio ASC LIMIT 1");
    $stats['mueble_mas_economico'] = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : ['nombre_mueble' => 'N/A', 'precio' => 0.0];
    
    $top = [];
    $res = mysqli_query($conexion, "SELECT nombre_mueble, precio FROM muebles ORDER BY precio DESC LIMIT 5");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $top[] = $row;
        }
    }
    $stats['top_muebles_mas_costosos'] = $top;

    $todos = [];
    $res = mysqli_query($conexion, "SELECT id_mueble, nombre_mueble, material, precio FROM muebles ORDER BY nombre_mueble ASC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $todos[] = $row;
        }
    }
    $stats['muebles_todos'] = $todos;
    
    return $stats;
}

function obtenerEstadisticasReporte3($conexion) {
    $stats = [];
    
    $res = mysqli_query($conexion, "SELECT COUNT(*) as total_trabajos FROM trabajos");
    $totalTrabajos = $res ? (int)mysqli_fetch_assoc($res)['total_trabajos'] : 0;
    $res = mysqli_query($conexion, "SELECT COUNT(*) as total_clientes FROM clientes");
    $totalClientes = $res ? (int)mysqli_fetch_assoc($res)['total_clientes'] : 0;
    $stats['promedio_trabajos_por_cliente'] = ($totalClientes > 0) ? ($totalTrabajos / $totalClientes) : 0.0;
    
    $res = mysqli_query($conexion, "SELECT c.nombre, COUNT(t.id_trabajo) as total 
                                    FROM clientes c 
                                    JOIN trabajos t ON c.id_cliente = t.id_cliente 
                                    GROUP BY c.id_cliente 
                                    ORDER BY total DESC LIMIT 1");
    $stats['cliente_mas_activo'] = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : ['nombre' => 'N/A', 'total' => 0];

    $res = mysqli_query($conexion, "SELECT COUNT(DISTINCT id_cliente) as total FROM trabajos");
    $stats['clientes_con_trabajos_count'] = $res ? (int)mysqli_fetch_assoc($res)['total'] : 0;
    
    $actividad = [];
    $res = mysqli_query($conexion, "SELECT c.id_cliente, c.nombre, c.telefono, COUNT(t.id_trabajo) as total_trabajos 
                                    FROM clientes c 
                                    LEFT JOIN trabajos t ON c.id_cliente = t.id_cliente 
                                    GROUP BY c.id_cliente 
                                    ORDER BY total_trabajos DESC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $actividad[] = $row;
        }
    }
    $stats['clientes_actividad'] = $actividad;
    
    return $stats;
}

function obtenerEstadisticasReporte4($conexion) {
    $stats = [];
    
    $res = mysqli_query($conexion, "SELECT COUNT(*) as total FROM trabajos WHERE estado = 'Pendiente'");
    $stats['total_pendientes'] = $res ? (int)mysqli_fetch_assoc($res)['total'] : 0;
    
    $res = mysqli_query($conexion, "SELECT COUNT(*) as total FROM trabajos WHERE estado = 'En Progreso'");
    $stats['total_en_progreso'] = $res ? (int)mysqli_fetch_assoc($res)['total'] : 0;
    
    $res = mysqli_query($conexion, "SELECT COUNT(*) as total FROM trabajos WHERE estado = 'Finalizado'");
    $stats['total_finalizados'] = $res ? (int)mysqli_fetch_assoc($res)['total'] : 0;
    
    $res = mysqli_query($conexion, "SELECT COUNT(*) as total FROM trabajos");
    $total = $res ? (int)mysqli_fetch_assoc($res)['total'] : 0;
    
    $stats['porcentaje_cumplimiento'] = ($total > 0) ? ($stats['total_finalizados'] / $total * 100) : 0.0;
    
    $detalles = [];
    $res = mysqli_query($conexion, "SELECT t.id_trabajo, c.nombre as cliente_nombre, m.nombre_mueble, t.fecha_trabajo, t.estado 
                                    FROM trabajos t 
                                    JOIN clientes c ON t.id_cliente = c.id_cliente 
                                    JOIN muebles m ON t.id_mueble = m.id_mueble 
                                    ORDER BY t.fecha_trabajo DESC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $detalles[] = $row;
        }
    }
    $stats['trabajos_detallados'] = $detalles;
    
    return $stats;
}

function obtenerEstadisticasReporte5($conexion) {
    $stats = [];
    
    $res = mysqli_query($conexion, "SELECT SUM(m.precio) as total_val, AVG(m.precio) as prom_val 
                                    FROM trabajos t 
                                    JOIN muebles m ON t.id_mueble = m.id_mueble");
    $row = $res ? mysqli_fetch_assoc($res) : null;
    $stats['valor_total'] = $row ? (float)$row['total_val'] : 0.0;
    $stats['valor_promedio'] = $row ? (float)$row['prom_val'] : 0.0;
    
    $res = mysqli_query($conexion, "SELECT SUM(m.precio) as total_val 
                                    FROM trabajos t 
                                    JOIN muebles m ON t.id_mueble = m.id_mueble 
                                    WHERE t.estado = 'Finalizado'");
    $stats['valor_finalizados'] = ($res && $row = mysqli_fetch_assoc($res)) ? (float)$row['total_val'] : 0.0;
    
    $valorizacion = [];
    $res = mysqli_query($conexion, "SELECT t.estado, COUNT(t.id_trabajo) as cantidad, SUM(m.precio) as total_valor 
                                    FROM trabajos t 
                                    JOIN muebles m ON t.id_mueble = m.id_mueble 
                                    GROUP BY t.estado");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $row['total_valor'] = (float)$row['total_valor'];
            $row['porcentaje'] = ($stats['valor_total'] > 0) ? ($row['total_valor'] / $stats['valor_total'] * 100) : 0.0;
            $valorizacion[] = $row;
        }
    }
    $stats['valorizacion_por_estado'] = $valorizacion;
    
    return $stats;
}

function obtenerEstadisticasReporte6($conexion) {
    $stats = [];
    
    $res = mysqli_query($conexion, "SELECT COUNT(*) as total_muebles FROM muebles");
    $totalMuebles = $res ? (int)mysqli_fetch_assoc($res)['total_muebles'] : 0;
    
    $res = mysqli_query($conexion, "SELECT material, COUNT(*) as cantidad 
                                    FROM muebles 
                                    GROUP BY material 
                                    ORDER BY cantidad DESC LIMIT 1");
    $stats['material_mas_utilizado'] = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : ['material' => 'N/A', 'cantidad' => 0];
    
    $res = mysqli_query($conexion, "SELECT COUNT(DISTINCT material) as total_mats FROM muebles");
    $stats['total_materiales'] = $res ? (int)mysqli_fetch_assoc($res)['total_mats'] : 0;
    
    $stats['promedio_muebles_por_material'] = ($stats['total_materiales'] > 0) ? ($totalMuebles / $stats['total_materiales']) : 0.0;
    
    $materiales = [];
    $res = mysqli_query($conexion, "SELECT material, COUNT(*) as cantidad 
                                    FROM muebles 
                                    GROUP BY material 
                                    ORDER BY cantidad DESC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $row['cantidad'] = (int)$row['cantidad'];
            $row['porcentaje'] = ($totalMuebles > 0) ? ($row['cantidad'] / $totalMuebles * 100) : 0.0;
            $materiales[] = $row;
        }
    }
    $stats['muebles_por_material'] = $materiales;
    
    return $stats;
}

function obtenerTrabajosRecientes($conexion, $limite) {
    $sql = "SELECT t.id_trabajo, t.fecha_trabajo, t.estado, c.nombre as cliente, m.nombre_mueble as mueble
            FROM trabajos t
            INNER JOIN clientes c ON t.id_cliente = c.id_cliente
            INNER JOIN muebles m ON t.id_mueble = m.id_mueble
            ORDER BY t.id_trabajo DESC LIMIT ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $limite);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $trabajos = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $trabajos[] = $row;
        }
    }
    mysqli_stmt_close($stmt);
    return $trabajos;
}

function obtenerTrabajosHoy($conexion) {
    $sql = "SELECT COUNT(*) as total FROM trabajos WHERE DATE(fecha_trabajo) = CURDATE()";
    $result = mysqli_query($conexion, $sql);
    $total = 0;
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $total = $row['total'];
    }
    return $total;
}

// DESPACHADOR DE GENERACIÓN DE PDF
if (isset($_GET['opc']) && $_GET['opc'] === 'generar_pdf') {
    $rol = $_SESSION['rol'] ?? '';
    if ($rol !== 'administrador') {
        die("Acceso denegado. Solo administradores pueden generar reportes.");
    }
    $tipo           = $_GET['tipo'] ?? '1';
    $usuario_emisor = $_SESSION['username'] ?? 'Admin';
    $fecha_emision  = date('d-m-Y H:i:s');

    $data = [];
    switch ($tipo) {
        case '1': $data = obtenerEstadisticasReporte1($conexion); break;
        case '2': $data = obtenerEstadisticasReporte2($conexion); break;
        case '3': $data = obtenerEstadisticasReporte3($conexion); break;
        case '4': $data = obtenerEstadisticasReporte4($conexion); break;
        case '5': $data = obtenerEstadisticasReporte5($conexion); break;
        case '6': $data = obtenerEstadisticasReporte6($conexion); break;
        default:  die("Tipo de reporte inválido.");
    }

    require_once __DIR__ . '/../view/reportes/PDFReporte.php';
    $pdf = new PDFReporte();
    $pdf->construirReporte($tipo, $data, $usuario_emisor, $fecha_emision);
    exit;
}
?>
