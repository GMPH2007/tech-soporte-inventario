<div align="center">

# ⚡ TECH & SOPORTE v2.0 ⚡

<p align="center">
  <a href="https://github.com/misaelpintado"><img src="https://img.shields.io/badge/DEVELOPER-MISAEL%20PINTADO-00c853?style=for-the-badge&logo=github&logoColor=white" alt="Developer"></a>
  <a href="#"><img src="https://img.shields.io/badge/CO--DEVELOPER-DAYRON%20URBINA-a855f7?style=for-the-badge&logo=github&logoColor=white" alt="Co-Developer"></a>
  <a href="#"><img src="https://img.shields.io/badge/DATABASE-MYSQL%20AUTO--SYNC-00b0ff?style=for-the-badge&logo=mysql&logoColor=white" alt="Database"></a>
</p>
<p align="center">
  <a href="#"><img src="https://img.shields.io/badge/AI-CO--PILOT%20INTEGRATED-ffab00?style=for-the-badge&logo=nvidia&logoColor=black" alt="AI"></a>
  <a href="#"><img src="https://img.shields.io/badge/SECURITY-HARDENED%20SHIELD-ff1744?style=for-the-badge&logo=securityScorecard&logoColor=white" alt="Security"></a>
</p>

```ascii
  ████████╗███████╗██╗  ██╗    ██████╗     ███████╗██████╗ ██████╗ ██████╗ ██████╗ ████████╗███████╗
  ╚══██╔══╝██╔════╝██║  ██║    ██╔══██╗    ██╔════╝██╔══██╗██╔══██╗██╔══██╗██╔══██╗╚══██╔══╝██╔════╝
     ██║   █████╗  ███████║    ██████╔╝    ███████╗██║  ██║██████╔╝██║  ██║██████╔╝   ██║   █████╗  
     ██║   ██╔══╝  ██╔══██║    ██╔══██╗    ╚════██║██║  ██║██╔═══╝ ██║  ██║██╔══██╗   ██║   ██╔══╝  
     ██║   ███████╗██║  ██║    ██████╔╝    ███████║██████╔╝██║     ╚██████╔╝██║  ██║   ██║   ███████╗
     ╚═╝   ╚══════╝╚═╝  ╚═╝    ╚═════╝     ╚══════╝╚═════╝ ╚═╝      ╚═════╝ ╚═╝  ╚═╝   ╚═╝   ╚══════╝
```

### 🚀 **Plataforma Inteligente de Gestión de Inventario y Soporte Técnico**
*Un ecosistema web moderno, seguro y optimizado en tiempo real con autenticación de sesiones, métricas de inventario y exportación de datos.*

---

🌐 [Ver Aplicación en Producción](#) • ⚖️ [Términos Legales](#) • 👥 [Nuestro Equipo](#) • 🛡️ [Política de Seguridad](#)

</div>

---

## 📖 Descripción General

**Tech & Soporte** es un sistema web completo de gestión de inventarios y servicios técnicos diseñado para optimizar el control de stock, productos hardware, periféricos y servicios de reparación. La plataforma cuenta con un sistema de autenticación de usuarios por sesión en PHP, encriptación avanzada de contraseñas, métricas en tiempo real, alertas de bajo stock, y exportación a archivos CSV.

---

## ✨ Características Principales

- 🔐 **Sistema de Autenticación Completo**: Login y Registro de usuarios con contraseñas encriptadas mediante `password_hash()` (BCRYPT) y verificación segura con `password_verify()`.
- 👁️ **Visibilidad de Contraseña**: Botón interactivo para mostrar u ocultar la clave en tiempo real.
- ⚡ **Relleno Rápido (1-Click)**: Botón de demostración para autollenar credenciales de prueba de forma instantánea.
- 📊 **Dashboard de Métricas KPIs**:
  - Total de productos registrados.
  - Valor total acumulado del inventario ($).
  - Alerta dinámica de ítems con Stock Bajo (< 5 unidades).
- 📦 **Gestión de Inventario (CRUD)**: Creación, lectura, edición interactiva (`editar.php`) y eliminación segura de productos.
- 🔍 **Buscador & Filtro por Categorías**: Búsqueda en tiempo real por nombre y filtro por categoría (Hardware, Periférico, Soporte/Reparación).
- 📥 **Exportación e Impresión**:
  - Exportación con 1 clic a informe CSV compatible con Excel.
  - Formato limpio optimizado para impresión de catálogos.
- 🎨 **Diseño Moderno & Animaciones**: Interfaz tipo Glassmorphic con orbes resplandecientes en movimiento, tipografía *Plus Jakarta Sans* y componentes responsive.

---

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 8.x con Prepared Statements (MySQLi)
- **Base de Datos**: MySQL / MariaDB (`db_inventario`)
- **Frontend**: HTML5, Vanilla CSS3 (Custom Variables, Flexbox, Keyframe Animations), JavaScript ES6
- **Tipografía**: Google Fonts (Plus Jakarta Sans)
- **Iconografía**: SVG Inline vectorial

---

## 🚀 Instalación y Configuración Rápida

1. **Clonar o Descargar el Repositorio**:
   ```bash
   git clone https://github.com/misaelpintado/tech-soporte-inventario.git
   ```

2. **Colocar en el servidor web (XAMPP / WAMP / LAMP)**:
   Copiar la carpeta en `htdocs` (ejemplo: `C:\xampp\htdocs\CARRILLO`).

3. **Iniciar Apache y MySQL en XAMPP**.

4. **Acceso Inmediato**:
   Navega en tu navegador a:
   `http://localhost/CARRILLO/login.php`

> 💡 **Nota**: La base de datos `db_inventario` y las tablas `usuarios` y `productos` se crean de forma automática al iniciar la app.

---

## 🔑 Credenciales por Defecto

| Rol | Usuario | Contraseña |
| :--- | :--- | :--- |
| **Administrador** | `admin` | `admin123` |

---

## 👨‍💻 Autor & Créditos

- **Desarrollador Principal**: Misael Pintado
- **Co-Desarrollador**: Dayron Urbina
- **Licencia**: AGPL-3.0 License
