<?php
session_start();

// 🔒 PROTECCIÓN: Si no hay sesión, regresa al login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.html?error=' . urlencode('Debes iniciar sesión primero.'));
    exit();
}

// Timeout de sesión: 30 minutos de inactividad
$timeout = 1800;
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $timeout) {
    session_unset();
    session_destroy();
    header('Location: index.html?error=' . urlencode('Sesión expirada. Inicia sesión de nuevo.'));
    exit();
}
$_SESSION['login_time'] = time(); // Renovar tiempo
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal LMH — Bienvenido</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #0d1b2a;
            color: #e0e6ef;
            min-height: 100vh;
        }

        header {
            background: #1a2e45;
            border-bottom: 3px solid #c8a951;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 1.4rem;
            color: #c8a951;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info span { font-size: 0.9rem; color: #a0b4c8; }
        .user-info strong { color: #e0e6ef; }

        .btn-logout {
            background: #c8a951;
            color: #0d1b2a;
            border: none;
            padding: 0.5rem 1.2rem;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: background 0.2s;
        }

        .btn-logout:hover { background: #e8c96a; }

        main {
            max-width: 900px;
            margin: 3rem auto;
            padding: 0 1.5rem;
        }

        .welcome-card {
            background: #1a2e45;
            border: 1px solid #2a4060;
            border-left: 4px solid #c8a951;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .welcome-card h2 { font-size: 1.6rem; margin-bottom: 0.5rem; }
        .welcome-card p  { color: #7a96b0; font-size: 0.95rem; }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .info-item {
            background: #1a2e45;
            border: 1px solid #2a4060;
            border-radius: 8px;
            padding: 1.2rem;
            text-align: center;
        }

        .info-item .label { font-size: 0.75rem; color: #7a96b0; text-transform: uppercase; letter-spacing: 1px; }
        .info-item .value { font-size: 1.1rem; font-weight: 700; color: #c8a951; margin-top: 0.3rem; }
    </style>
</head>
<body>

<header>
    <h1>Portal LMH</h1>
    <div class="user-info">
        <span>Bienvenido, <strong><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></strong></span>
        <a href="logout.php" class="btn-logout">Cerrar sesión</a>
    </div>
</header>

<main>
    <div class="welcome-card">
        <h2>¡Bienvenido al Sistema, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>!</h2>
        <p>Has iniciado sesión correctamente en el portal del Liceo Militar de Honduras.</p>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="label">Usuario</div>
            <div class="value"><?= htmlspecialchars($_SESSION['usuario_user']) ?></div>
        </div>
        <div class="info-item">
            <div class="label">Rol</div>
            <div class="value"><?= ucfirst($_SESSION['usuario_rol']) ?></div>
        </div>
        <div class="info-item">
            <div class="label">ID de sesión</div>
            <div class="value">#<?= $_SESSION['usuario_id'] ?></div>
        </div>
    </div>
</main>

</body>
</html>