<?php
require_once 'conexion.php';

// Si ya tiene sesión activa, redirigir al inventario
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$error_msg = "";
$success_msg = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] == 'credenciales') {
        $error_msg = "Usuario o contraseña incorrectos.";
    } elseif ($_GET['error'] == 'no_session') {
        $error_msg = "Debes iniciar sesión para acceder al sistema.";
    } elseif ($_GET['error'] == 'campos_vacios') {
        $error_msg = "Por favor completa todos los campos.";
    }
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'logout') {
        $success_msg = "Has cerrado sesión correctamente.";
    } elseif ($_GET['msg'] == 'registrado') {
        $success_msg = "¡Registro exitoso! Ya puedes iniciar sesión.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Tech & Soporte</title>
    <link rel="stylesheet" href="estilo.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="auth-body">

    <!-- Glowing Animated Background Orbs -->
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
    <div class="glow-orb orb-3"></div>

    <div class="auth-container">

        <div class="auth-card">

            <div class="brand-header">
                <div class="brand-logo-animated">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                        <line x1="8" y1="21" x2="16" y2="21"></line>
                        <line x1="12" y1="17" x2="12" y2="21"></line>
                    </svg>
                </div>
                <div class="brand-title">
                    <span class="brand-name">Tech & Soporte</span>
                    <span class="brand-tag">Gestión de Inventario</span>
                </div>
            </div>

            <!-- Tabs de navegación -->
            <div class="auth-tabs">
                <a href="login.php" class="tab-btn active">Iniciar Sesión</a>
                <a href="registro.php" class="tab-btn">Registrarse</a>
            </div>

            <div class="form-title-block">
                <h2>¡Hola de nuevo! 👋</h2>
                <p>Ingresa tus datos para acceder al panel principal</p>
            </div>

            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger animated-fadeIn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <span><?php echo htmlspecialchars($error_msg); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success animated-fadeIn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    <span><?php echo htmlspecialchars($success_msg); ?></span>
                </div>
            <?php endif; ?>

            <form action="procesar_login.php" method="POST" class="auth-form" id="loginForm">
                
                <div class="form-group">
                    <label for="usuario">Usuario o Email</label>
                    <div class="input-group">
                        <div class="input-prefix">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </div>
                        <input type="text" id="usuario" name="usuario" placeholder="Ej. admin" required autofocus autocomplete="username">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-group">
                        <div class="input-prefix">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </div>
                        <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required autocomplete="current-password">
                        
                        <button type="button" class="btn-toggle-pwd" id="togglePassword" title="Mostrar u ocultar contraseña">
                            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-animated">
                    <span>Ingresar al Sistema</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </button>
            </form>

            <div class="quick-login-card">
                <div class="quick-login-info">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    <span>Credenciales de prueba:</span>
                </div>
                <button type="button" class="quick-fill-btn" id="fillAdminBtn">
                    <span><code>admin</code> / <code>admin123</code></span>
                    <span class="fill-tag">Auto-rellenar</span>
                </button>
            </div>

            <div class="auth-footer">
                <p>¿Aún no tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
            </div>

        </div>
    </div>

    <!-- Script de Visibilidad de Clave y Relleno -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');
            const fillAdminBtn = document.getElementById('fillAdminBtn');
            const usuarioInput = document.getElementById('usuario');

            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', function() {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    
                    if (isPassword) {
                        eyeIcon.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>`;
                        togglePasswordBtn.classList.add('active');
                    } else {
                        eyeIcon.innerHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>`;
                        togglePasswordBtn.classList.remove('active');
                    }
                });
            }

            if (fillAdminBtn) {
                fillAdminBtn.addEventListener('click', function() {
                    usuarioInput.value = 'admin';
                    passwordInput.value = 'admin123';
                    usuarioInput.focus();
                });
            }
        });
    </script>
</body>
</html>
