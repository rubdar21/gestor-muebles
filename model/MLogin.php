<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../config/Cconexion.php';
    $conexion = Conexion::conectar();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        if (empty($username) || empty($password)) {
            throw new Exception('Usuario y contraseña son obligatorios.');
        }

        if (strlen($username) < 4 || strlen($username) > 30 || !preg_match('/^\w{4,30}$/', $username)) {
            throw new Exception('El usuario debe tener entre 4 y 30 caracteres, sin espacios y solo letras, números y guion bajo.');
        }

        if (strlen($password) < 8 || strlen($password) > 64) {
            throw new Exception('La contraseña debe tener entre 8 y 64 caracteres.');
        }

        $sql = "SELECT id, username, password, rol FROM usuarios WHERE username = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $usuario = null;
        if ($result && $row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $usuario = $row;
            }
        }
        mysqli_stmt_close($stmt);

        if (!$usuario) {
            throw new Exception('Credenciales inválidas o usuario no registrado.');
        }

        $_SESSION['user_id']  = $usuario['id'];
        $_SESSION['username'] = $usuario['username'];
        $_SESSION['rol']      = $usuario['rol'];
        header('Location: ../index.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['login_error'] = '⚠️ ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    }
}

// Renderizar cuadro de error de inicio de sesión si existe
if (isset($_SESSION['login_error'])) {
    echo '<div class="alert-error">' . $_SESSION['login_error'] . '</div>';
    unset($_SESSION['login_error']);
}
?>
