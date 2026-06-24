<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /PROYECTO_MUEBLES/controller/opciones.php?opc=login');
    exit;
}

include_once 'config/Cconexion.php';
include_once 'model/MReportes.php';

$conexion = Conexion::conectar();
$rol = $_SESSION['rol'] ?? '';

// Carga de datos utilizando métodos de modelos (cero consultas SQL directas)
$contadores = obtenerContadoresGenerales($conexion);
$total_clientes = $contadores['total_clientes'];
$total_muebles = $contadores['total_muebles'];
$total_trabajos = $contadores['total_trabajos'];
$trabajos_hoy = obtenerTrabajosHoy($conexion);
$recientes = obtenerTrabajosRecientes($conexion, 5);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal - GestorPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/PROYECTO_MUEBLES/public/ext/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/PROYECTO_MUEBLES/public/css/style.css?v=<?= time() ?>">
</head>
<body>
    
    <?php
    $sidebarAvatar = strtoupper(substr($_SESSION['username'] ?? 'Usuario', 0, 2));
    include __DIR__ . '/view/layout/sidebar.html';
    ?>

    <div class="main-content">
        <?php include __DIR__ . '/view/layout/topbar.html'; ?>

        <div class="page-container anim-slide-up">
            <div class="page-header">
                <h1>Panel Principal</h1>
                <p>Resumen general del sistema de carpintería</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger bg-danger-glow border-danger text-danger mb-4 p-3" style="border-radius: 10px;">
                    ⚠️ <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <!-- Dashboard Cards -->
            <div class="card-container">
                <div class="gestor-card">
                    <div class="card-top">
                        <span class="card-title">Total Clientes</span>
                        <div class="card-icon-wrapper">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="card-bottom">
                        <div class="card-value"><?= htmlspecialchars($total_clientes, ENT_QUOTES, 'UTF-8') ?></div>
                        <span class="card-trend">+8.2%</span>
                    </div>
                </div>
                
                <div class="gestor-card">
                    <div class="card-top">
                        <span class="card-title">Catálogo Muebles</span>
                        <div class="card-icon-wrapper">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M4 18v3h3v-3h10v3h3v-3c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v7c0 1.1.9 2 2 2zM19 9v4H5V9h14zM2 5h20v2H2z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="card-bottom">
                        <div class="card-value"><?= htmlspecialchars($total_muebles, ENT_QUOTES, 'UTF-8') ?></div>
                        <span class="card-trend">+14%</span>
                    </div>
                </div>

                <div class="gestor-card">
                    <div class="card-top">
                        <span class="card-title">Trabajos Registrados</span>
                        <div class="card-icon-wrapper">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.3C.5 6.7.9 9.8 2.9 11.8c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.6z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="card-bottom">
                        <div class="card-value"><?= htmlspecialchars($total_trabajos, ENT_QUOTES, 'UTF-8') ?></div>
                        <span class="card-trend">+18.5%</span>
                    </div>
                </div>

                <div class="gestor-card">
                    <div class="card-top">
                        <span class="card-title">Nuevos Hoy</span>
                        <div class="card-icon-wrapper">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="card-bottom">
                        <div class="card-value"><?= htmlspecialchars($trabajos_hoy, ENT_QUOTES, 'UTF-8') ?></div>
                        <span class="card-trend <?= ($trabajos_hoy == 0) ? 'negative' : '' ?>"><?= ($trabajos_hoy > 0) ? '+12%' : '0%' ?></span>
                    </div>
                </div>
            </div>

            <!-- Interactive Chart Panel Grid -->
            <div class="chart-panel-grid">
                <div class="chart-panel">
                    <div class="chart-header">
                        <h3>Tendencias de Trabajos Mensuales</h3>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <span class="legend-dot"></span> Trabajos
                            </div>
                        </div>
                    </div>
                    <!-- Target container for our interactive SVG line graph -->
                    <div id="dashboard-chart" class="chart-canvas-wrapper" 
                         data-clientes="<?= htmlspecialchars($total_clientes, ENT_QUOTES, 'UTF-8') ?>" 
                         data-muebles="<?= htmlspecialchars($total_muebles, ENT_QUOTES, 'UTF-8') ?>" 
                         data-trabajos="<?= htmlspecialchars($total_trabajos, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <!-- Accent quick actions card panel -->
                <div class="chart-panel" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div class="chart-header" style="margin-bottom: 12px;">
                        <h3>Información de Taller</h3>
                    </div>
                    <div style="flex: 1; display: flex; flex-direction: column; justify-content: center; gap: 14px;">
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6;">
                            Gestione eficientemente el catálogo de muebles, registre las solicitudes de clientes y controle el estado operativo en tiempo real.
                        </p>
                        <div style="border-top: 1px solid var(--steel-border); padding-top: 14px;">
                            <span style="font-size: 0.72rem; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 1px; display: block; margin-bottom: 6px;">Estado del catálogo</span>
                            <div style="height: 6px; background: rgba(255,255,255,0.03); border-radius: 4px; overflow: hidden; border: 1px solid var(--steel-border);">
                                <div style="width: 72%; height: 100%; background: var(--accent); border-radius: 4px;"></div>
                            </div>
                        </div>
                    </div>
                    <?php if($rol === 'administrador'): ?>
                    <a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=13" class="btn btn-custom w-100" style="margin-top: 20px; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                        🔨 Nuevo Trabajo
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent list section -->
            <div class="section-panel">
                <h3>Últimos Trabajos Registrados</h3>
                <?php if(count($recientes) > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Mueble</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recientes as $row): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($row['id_trabajo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['cliente'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['mueble'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['fecha_trabajo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="badge badge-<?= ($row['estado'] == 'Pendiente') ? 'pendiente' : (($row['estado'] == 'Finalizado') ? 'finalizado' : 'progreso') ?>">
                                        <?= htmlspecialchars($row['estado'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <!-- Illustrated empty state for the dashboard recent tasks table -->
                <div class="empty-state-container">
                    <svg class="empty-state-ill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.008 1.24l.885 1.77a2.25 2.25 0 002.007 1.24h1.98a2.25 2.25 0 002.007-1.24l.885-1.77a2.25 2.25 0 012.007-1.24h3.86m-18 0h18M12 3v9m-3-3l3 3 3-3" />
                    </svg>
                    <h4>No hay trabajos recientes</h4>
                    <p>Registra las tareas de carpintería y fabricación de muebles para comenzar a ver las estadísticas.</p>
                    <?php if($rol === 'administrador'): ?>
                        <a href="/PROYECTO_MUEBLES/controller/opciones.php?opc=13" class="btn btn-custom" style="text-decoration: none;">Crear Primer Trabajo</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="/PROYECTO_MUEBLES/public/js/index.js"></script>
</body>
</html>
