<?php
require_once 'conexion.php';

// Si ya está autenticado, no necesita registrarse
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$error_msg = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] == 'existe_usuario') {
        $error_msg = "El nombre de usuario ya está registrado.";
    } elseif ($_GET['error'] == 'existe_email') {
        $error_msg = "El correo electrónico ya está registrado.";
    } elseif ($_GET['error'] == 'campos_vacios') {
        $error_msg = "Por favor completa todos los campos obligatorios.";
    } elseif ($_GET['error'] == 'clave_corta') {
        $error_msg = "La contraseña debe tener al menos 6 caracteres.";
    } elseif ($_GET['error'] == 'db_error') {
        $error_msg = "Ocurrió un error al procesar el registro. Inténtalo de nuevo.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cuenta - Tech & Soporte</title>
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
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                </div>
                <div class="brand-title">
                    <span class="brand-name">Tech & Soporte</span>
                    <span class="brand-tag">Gestión de Inventario</span>
                </div>
            </div>

            <!-- Tabs de navegación -->
            <div class="auth-tabs">
                <a href="login.php" class="tab-btn">Iniciar Sesión</a>
                <a href="registro.php" class="tab-btn active">Registrarse</a>
            </div>

            <div class="form-title-block">
                <h2>Crea tu cuenta ✨</h2>
                <p>Únete para administrar el inventario del sistema</p>
            </div>

            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger animated-fadeIn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <span><?php echo htmlspecialchars($error_msg); ?></span>
                </div>
            <?php endif; ?>

            <form action="procesar_registro.php" method="POST" class="auth-form">
                
                <div class="form-group">
                    <label for="nombre">Nombre Completo</label>
                    <div class="input-group">
                        <div class="input-prefix">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </div>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej. Juan Pérez" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="usuario">Nombre de Usuario</label>
                    <div class="input-group">
                        <div class="input-prefix">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"></circle><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path></svg>
                        </div>
                        <input type="text" id="usuario" name="usuario" placeholder="Ej. jperez" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <div class="input-group">
                        <div class="input-prefix">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </div>
                        <input type="email" id="email" name="email" placeholder="juan@ejemplo.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña (Mínimo 6 caracteres)</label>
                    <div class="input-group">
                        <div class="input-prefix">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </div>
                        <input type="password" id="password" name="password" placeholder="••••••••" required minlength="6">
                        
                        <button type="button" class="btn-toggle-pwd" id="togglePassword" title="Mostrar u ocultar contraseña">
                            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-animated">
                    <span>Registrar Cuenta</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                </button>
            </form>

            <div class="auth-footer">
                <p>¿Ya tienes una cuenta? <a href="login.php">Inicia Sesión aquí</a></p>
            </div>

        </div>
    </div>

    <!-- Script de Visibilidad de Clave -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');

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
        });
    </script>
</body>
</html>
