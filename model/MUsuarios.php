<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/Cconexion.php';

class ManejadorUsuarios {
    
    /**
     * Obtener lista de todos los usuarios
     */
    public static function obtenerTodosLosUsuarios($conexion) {
        $sql = "SELECT id, username, rol, nombre, apellido FROM usuarios ORDER BY username ASC";
        $result = mysqli_query($conexion, $sql);
        
        if (!$result) {
            throw new Exception("Error al obtener usuarios: " . mysqli_error($conexion));
        }
        
        $usuarios = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $usuarios[] = $row;
        }
        
        return $usuarios;
    }
    
    /**
     * Obtener un usuario por ID
     */
    public static function obtenerUsuarioPorId($conexion, $id) {
        $sql = "SELECT id, username, rol, nombre, apellido FROM usuarios WHERE id = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $usuario = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        
        return $usuario;
    }
    
    /**
     * Cambiar el rol de un usuario
     */
    public static function cambiarRolUsuario($conexion, $usuario_id, $nuevo_rol) {
        // Validar rol permitido
        $roles_permitidos = ['administrador', 'cliente'];
        if (!in_array($nuevo_rol, $roles_permitidos)) {
            throw new Exception("Rol inválido. Roles permitidos: administrador, cliente");
        }
        
        // No permitir que un usuario se quite a sí mismo los permisos de admin
        if ($_SESSION['user_id'] == $usuario_id && $_SESSION['rol'] === 'administrador' && $nuevo_rol !== 'administrador') {
            throw new Exception("No puedes quitarte a ti mismo los permisos de administrador.");
        }
        
        $sql = "UPDATE usuarios SET rol = ? WHERE id = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "si", $nuevo_rol, $usuario_id);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error al actualizar rol: " . mysqli_stmt_error($stmt));
        }
        
        mysqli_stmt_close($stmt);
        return true;
    }
    
    /**
     * Obtener conteo de usuarios por rol
     */
    public static function obtenerEstadisticasUsuarios($conexion) {
        $sql = "SELECT rol, COUNT(*) as cantidad FROM usuarios GROUP BY rol";
        $result = mysqli_query($conexion, $sql);
        
        $stats = [
            'administrador' => 0,
            'usuario' => 0,
            'total' => 0
        ];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $stats[$row['rol']] = intval($row['cantidad']);
        }
        
        $stats['total'] = array_sum([$stats['administrador'], $stats['usuario']]);
        return $stats;
    }
}
?>
