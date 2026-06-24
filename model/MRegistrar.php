<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Registra un nuevo usuario en la base de datos.
 * @param string $nombre   Nombre del usuario
 * @param string $apellido Apellido del usuario
 * @param string $password Contraseña en texto plano (se hashea internamente)
 */
function registrarUsuario($nombre, $apellido, $password) {
    require_once __DIR__ . '/../config/Cconexion.php';
    $conexion = Conexion::conectar();

    $username = trim($_POST['username'] ?? '');
    $rol      = trim($_POST['rol'] ?? 'cliente');

    // --- Validaciones del servidor ---
    if (empty($nombre) || empty($apellido) || empty($username) || empty($password)) {
        throw new Exception('Todos los campos son obligatorios.');
    }

    // Validar nombre y apellido: solo letras y espacios, 3-50 caracteres
    $namePattern = '/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,50}$/';
    if (!preg_match($namePattern, $nombre)) {
        throw new Exception('El nombre debe tener entre 3 y 50 caracteres y contener solo letras.');
    }
    if (!preg_match($namePattern, $apellido)) {
        throw new Exception('El apellido debe tener entre 3 y 50 caracteres y contener solo letras.');
    }

    // Validar username: alfanumérico + guion bajo, 4-30 caracteres
    if (!preg_match('/^\w{4,30}$/', $username)) {
        throw new Exception('El usuario debe tener entre 4 y 30 caracteres (letras, números y guion bajo).');
    }

    // Validar password: mínimo 8 caracteres
    if (strlen($password) < 8 || strlen($password) > 64) {
        throw new Exception('La contraseña debe tener entre 8 y 64 caracteres.');
    }

    // Validar rol
    $roles_validos = ['cliente', 'administrador'];
    if (!in_array($rol, $roles_validos)) {
        throw new Exception('El rol seleccionado no es válido.');
    }

    // Verificar que el username no exista
    $sql_check = "SELECT COUNT(*) as total FROM usuarios WHERE username = ?";
    $stmt = mysqli_prepare($conexion, $sql_check);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($row['total'] > 0) {
        throw new Exception('El nombre de usuario ya está registrado. Elige otro.');
    }

    // Hashear la contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar el nuevo usuario
    $sql = "INSERT INTO usuarios (username, nombre, apellido, password, rol) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $username, $nombre, $apellido, $password_hash, $rol);
    $res = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if (!$res) {
        throw new Exception('Error al registrar el usuario. Intenta de nuevo.');
    }

    mysqli_close($conexion);
}

// --- Procesamiento del formulario de registro ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    try {
        // Validar que las contraseñas coincidan
        if ($password !== $confirm) {
            throw new Exception('Las contraseñas no coinciden.');
        }

        // Llamar registrarUsuario
        registrarUsuario($nombre, $apellido, $password);

        $_SESSION['registro_ok'] = '✓ ¡Registro exitoso! Ahora puedes iniciar sesión.';
        header('Location: /PROYECTO_MUEBLES/controller/opciones.php?opc=login');
        exit;
    } catch (Exception $e) {
        $_SESSION['registro_error'] = '⚠️ ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        header('Location: /PROYECTO_MUEBLES/controller/opciones.php?opc=login&tab=registro');
        exit;
    }
}
?>
