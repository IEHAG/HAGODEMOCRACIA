# HAGO DEMOCRACIA - Sistema de Votación

Sistema de votación premium para instituciones educativas, desarrollado en PHP y MySQL.

## 🚀 Requisitos de Instalación

1.  **XAMPP**: Necesitas tener XAMPP instalado (recomendado PHP 7.4 o superior).
2.  **Base de Datos**: Importar el archivo SQL ubicado en la carpeta `/SQL` a través de phpMyAdmin.
3.  **Configuración**:
    *   Renombra el archivo `includes/Datos_ConexionBBDD.example.php` a `includes/Datos_ConexionBBDD.php`.
    *   Ajusta los parámetros de conexión (`$db_host`, `$db_nombre`, `$db_usuario`, `$db_clave`) según tu entorno local.

## 📁 Estructura del Proyecto

*   `/admin`: Panel administrativo y resultados en vivo.
*   `/votacion`: Interfaz de votación (Tarjetón).
*   `/assets`: Imágenes, logos y estilos CSS.
*   `/includes`: Archivos de configuración de base de datos.

## 🛡️ Seguridad

> [!CAUTION]
> **No subir el archivo `Datos_ConexionBBDD.php` real al servidor público de GitHub.** El sistema ya incluye un `.gitignore` para prevenir esto.

---
© 2026 - HAGO DEMOCRACIA
Arquitectura por Ing. Víctor Cañola.
