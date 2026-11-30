# CycleSync+

Aplicaci?n web para seguimiento personal del ciclo menstrual.

> **Aviso**: CycleSync+ no proporciona diagnóstico médico ni sustituye la valoración de un profesional de salud. Las predicciones son estimaciones aproximadas.

## Stack

- **Frontend**: HTML, CSS, JavaScript puros
- **Backend**: PHP puro
- **Base de datos**: MySQL

## Estructura

- `public/`: document root del servidor web (punto de entrada, assets).
- `app/`: l?gica PHP (config, controladores, modelos, vistas, helpers).
- `database/`: migraciones y seeds SQL.
- `docs/`: SRS y diagramas del proyecto.
- `scripts/`: scripts de despliegue/utilidades.

## Requisitos

- PHP 8.1+ con extensi?n `pdo_mysql`
- MySQL 8+ / MariaDB compatible
- Servidor web (Apache/Nginx) con soporte PHP

## Instalaci?n en VPS (recomendado)

1. Clonar el repositorio:
   ```bash
   git clone <URL_DEL_REPO>
   cd cyclesync
   ```
2. Crear base de datos y usuario MySQL:
   ```sql
   CREATE DATABASE IF NOT EXISTS cyclesyncBD CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER IF NOT EXISTS 'cyclesync_userBD'@'localhost' IDENTIFIED BY 'TU_PASSWORD_SEGURA';
   GRANT ALL PRIVILEGES ON cyclesyncBD.* TO 'cyclesync_userBD'@'localhost';
   FLUSH PRIVILEGES;
   ```
3. Ejecutar migraciones y seed:
   ```bash
   mysql -u root -p < database/migrations/001_create_database.sql
   mysql -u cyclesync_userBD -p cyclesyncBD < database/migrations/002_create_tables.sql
   mysql -u cyclesync_userBD -p cyclesyncBD < database/seeds/001_seed_recomendaciones.sql
   ```
4. Configurar credenciales:
   ```bash
   cp app/config/database.example.php app/config/database.local.php
   ```
   Editar `app/config/database.local.php` con host, BD, usuario y contraseña.
5. Configurar el servidor web para que el **document root** apunte a `public/`.
6. Verificar permisos y habilitar HTTPS.

## Despliegue (GitHub -> VPS)

1. Subir el proyecto a GitHub (sin secretos ni archivos de entorno).
2. En el VPS: `git pull` para actualizar.
3. Ejecutar migraciones pendientes si las hay.
4. Verificar configuraci?n local (`app/config/database.local.php`) y permisos.

## Estado funcional (MVP)

- Registro/login/logout con sesiones PHP y contraseñas hasheadas.
- Confirmaci?n de cuenta y recordatorios simulados (registro en tabla `notificaciones`).
- Registro de ciclos y síntomas.
- Diario emocional privado por usuaria.
- Predicción aproximada del pr?ximo periodo (provisional: requiere >=2 ciclos completos; SP-01/SP-02 pendientes).
- Recomendaciones generales por fase estimada (contenido pendiente de validación SP-03).

## Documentaci?n

- Contexto y convenciones: `claude.md`
- Registro de actividades/decisiones: `bitacora.md`
- Requisitos: `docs/SRS entregable cycleSync.docx`

## Licencia

MIT - ver `LICENSE`.
