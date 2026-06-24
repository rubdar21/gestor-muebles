<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['rol'] = 'administrador';
$_SESSION['username'] = 'admin';

$_GET['op'] = '4';

// Capture output to inspect errors
ob_start();
include 'opciones.php';
$output = ob_get_clean();
echo "Execution completed. Output length: " . strlen($output) . "\n";
if (empty($output)) {
    echo "WARNING: Output is empty!\n";
} else {
    echo "First 200 chars:\n" . substr($output, 0, 200) . "\n...\n";
    echo "Last 200 chars:\n" . substr($output, -200) . "\n";
}
?>
