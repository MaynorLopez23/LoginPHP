<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login con CSS</title>
</head>
<!-- Agrega esto a tu index.php para mostrar errores de PHP -->
<script>
    const params = new URLSearchParams(window.location.search);
    const error = params.get('error');
    const msg   = params.get('msg');

    if (error) {
        // Muestra el error en tu contenedor de error del HTML
        const errorDiv = document.getElementById('error-msg'); // Ajusta el ID
        if (errorDiv) {
            errorDiv.textContent = decodeURIComponent(error);
            errorDiv.style.display = 'block';
        }
    }

    if (msg === 'sesion_cerrada') {
        const errorDiv = document.getElementById('error-msg');
        if (errorDiv) {
            errorDiv.textContent = 'Sesión cerrada correctamente.';
            errorDiv.style.display = 'block';
            errorDiv.style.color = '#28a745'; // Verde para éxito
        }
    }
</script>
<body> 
<form action="login.php" method="POST" class="login-form">
    <h2>Iniciar sesión</h2>
    <div class="usuario-container">
        <input type="text"     name="usuario"    placeholder="Usuario o correo">
    </div>
    <div class="contrasena">
        <input type="password" name="contrasena" placeholder="Contraseña">
    </div>
    <button type="submit">Iniciar sesión</button>
</form>
</body>
</html>