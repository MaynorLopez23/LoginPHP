<?php
session_start();

// Si ya hay sesión activa, redirige directo a la landing
if (isset($_SESSION['usuario_id'])) {
    header('Location: landing.php');
    exit();
}

require_once 'conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario    = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    // Validación básica
    if (empty($usuario) || empty($contrasena)) {
        $error = 'Por favor, completa todos los campos.';
    } else {

        // Consulta preparada (evita SQL Injection)
        $stmt = $conexion->prepare(
            "SELECT id, nombre, usuario, contrasena, rol
             FROM usuarios
             WHERE (usuario = ? OR correo = ?) AND activo = 1
             LIMIT 1"
        );
        $stmt->bind_param('ss', $usuario, $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $fila = $resultado->fetch_assoc();

            // Verificar contraseña con bcrypt
            if ($contrasena === $fila['contrasena']) {

                // Regenerar ID de sesión (seguridad)
                session_regenerate_id(true);

                // Guardar datos en sesión
                $_SESSION['usuario_id']     = $fila['id'];
                $_SESSION['usuario_nombre'] = $fila['nombre'];
                $_SESSION['usuario_user']   = $fila['usuario'];
                $_SESSION['usuario_rol']    = $fila['rol'];
                $_SESSION['login_time']     = time();

                $stmt->close();
                $conexion->close();

                header('Location: landing.php');
                exit();

            } else {
                $error = 'Credenciales incorrectas.';
            }
        } else {
            $error = 'Usuario no encontrado o cuenta inactiva.';
        }

        $stmt->close();
    }
    $conexion->close();
}

// Si hay error, redirige al login con mensaje
if ($error) {
    header('Location: index.php?error=' . urlencode($error));
    exit();
}

// Si llega GET sin sesión, redirige al login
header('Location: index.php');
exit();
?>