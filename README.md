# CycleSync+

Aplicación web para seguimiento personal del ciclo menstrual.

> **Aviso**: CycleSync+ no proporciona diagnóstico médico ni sustituye la valoración de un profesional de salud. Las predicciones y recomendaciones son estimaciones aproximadas y orientativas, y no constituyen un método anticonceptivo.

## Stack

- **Frontend**: HTML, CSS, JavaScript puros
- **Backend**: PHP puro
- **Base de datos**: MySQL

## Estructura

- `public/`: document root del servidor web (punto de entrada, assets).
- `app/`: lógica PHP (config, controladores, modelos, vistas, helpers).
- `database/`: migraciones y seeds SQL.
- `docs/`: SRS, diagramas y decisiones cerradas.
- `scripts/`: scripts de despliegue/utilidades.

## Requisitos

- PHP 8.1+ con extensión `pdo_mysql`
- MySQL 8+ / MariaDB compatible
- Servidor web (Apache/Nginx) con soporte PHP

## Instalación en VPS (recomendado)

1. Clonar el repositorio:
   ```bash
   git clone <URL_DEL_REPO>
   cd cyclesync
   ```
2. Crear base de datos y usuario MySQL:
   ```sql
   CREATE DATABASE IF NOT EXISTS cyclesync CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER IF NOT EXISTS 'cyclesync_user'@'localhost' IDENTIFIED BY 'TU_PASSWORD_SEGURA';
   GRANT ALL PRIVILEGES ON cyclesync.* TO 'cyclesync_user'@'localhost';
   FLUSH PRIVILEGES;
   ```
3. Ejecutar migraciones y seed:
   ```bash
   mysql -u root -p < database/migrations/001_create_database.sql
   mysql -u root -p < database/migrations/002_create_tables.sql
   mysql -u root -p < database/seeds/001_seed_recomendaciones.sql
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
3. Ejecutar migraciones pendientes si las hay (para una BD ya creada, la migración `003_actualizar_recomendaciones_sp03.sql` actualiza las recomendaciones a fuentes oficiales y `004_create_registros_relaciones_sexuales.sql` crea el registro diario de relaciones sexuales).
4. Verificar configuración local (`app/config/database.local.php`) y permisos.

## Estado funcional (MVP)

- Registro/login/logout con sesiones PHP y contraseñas hasheadas.
- Confirmación de cuenta y recordatorios simulados (registro en tabla `notificaciones`).
- Registro de ciclos y síntomas, sin fechas futuras ni rangos de ciclo superpuestos.
- Registro privado de relaciones sexuales por día, visible en el calendario.
- Formulario inicial de una sola vez tras crear la cuenta, con fecha de inicio y fin obligatorias del último periodo, duración del ciclo y datos de seguimiento.
- Diario emocional privado por usuaria, con estado de ánimo seleccionable desde una lista y entradas plegables por fecha.
- Navegación con sección activa resaltada y confirmación antes de cerrar sesión.
- Predicción aproximada del próximo periodo desde 1 ciclo con duración conocida (SP-01/SP-02 cerrados).
- Fases estimadas en calendario (incluye un ciclo anterior y uno posterior a los registros) y dashboard con duración promedio y ovulación aproximada 14 días antes.
- Recomendaciones generales por fase con fuentes oficiales (SP-03 cerrado).
- Eliminación de registros y de cuenta desde "Mi cuenta" (SP-04 cerrado; sin borrado automático).

## Documentación

- Contexto y convenciones: `claude.md`
- Registro de actividades/decisiones: `bitacora.md`
- Decisiones SP-01 a SP-04: `docs/DECISIONES.md`
- Requisitos: `docs/SRS entregable cycleSync.docx`

## Licencia

MIT - ver `LICENSE`.
