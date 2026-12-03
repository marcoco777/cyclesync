# Bitácora del proyecto - CycleSync

Registro de progreso, decisiones y estado actual del proyecto.

## Entrada inicial - 2026-11-26

### Estado actual

- El workspace `C:\cyclesync` no es un repositorio Git.
- No se detectó código fuente en el directorio raíz; existen principalmente documentos y diagramas del proyecto.
- Archivos presentes:
  - `SRS entregable cycleSync.docx`
  - `DiagramaDeClasesCycleSync.pdf`
  - `CycleSync_diagrama_casos_de_uso.pdf`
  - `Diagrama de actividades Cycle sync.pdf`
  - `Diagrama de secuencia proyecto.jpeg`
  - `Diagrama de estados proyecto.jpeg`
  - `Diagrama de despliegue proyecto.jpeg`

### Decisiones

- Se creó `claude.md` para centralizar preferencias, convenciones y contexto de trabajo.
- Se creó `bitacora.md` para registrar progreso, decisiones y estado del proyecto.

### Progreso

- [x] Revisar contenido inicial del workspace.
- [x] Crear archivo de preferencias (`claude.md`).
- [x] Crear archivo de bitácora (`bitacora.md`).

### Próximos pasos sugeridos

- Revisar el SRS y diagramas para extraer requisitos, alcance y arquitectura esperada.
- Definir stack tecnológico y estructura inicial del repositorio.
- Inicializar control de versiones si se desea dar seguimiento formal al proyecto.
- Registrar nuevas decisiones y avances en esta bitácora.

## Actualización - 2026-11-26

### Progreso

- [x] Revisar SRS (`SRS entregable cycleSync.docx`) extrayendo contenido desde el DOCX.
- [x] Extraer texto de diagramas PDF legibles: clases, actividades.
- [x] Intentar revisar diagramas de casos de uso PDF y diagramas JPEG (secuencia, estados, despliegue).
- [x] Completar `claude.md` con contexto del proyecto, requisitos, modelo de dominio, flujo inicial y pendientes.

### Hallazgos

- **SRS**: Define CycleSync+ como app de seguimiento menstrual; incluye RF-01..RF-10, RNF-01..RNF-05, restricciones, supuestos y decisiones pendientes SP-01..SP-04.
- **Diagrama de clases**: Entidades Usuaria, Ciclo, Fase, Sintoma, EntradaDiario, Prediccion, Recomendacion con atributos/relaciones clave.
- **Diagrama de actividades**: Flujo de registro, validación, confirmación por correo, formulario inicial, ciclo irregular (18-45 días), notificaciones opcionales y generación de pronóstico.
- **Casos de uso PDF**: sin texto extraíble por `pypdf`; requiere revisión manual/visual.
- **Diagramas JPEG**: presentes, pero no interpretables automáticamente por el modelo actual; requieren revisión manual.

### Decisiones

- `claude.md` se trata como contexto operativo para agentes; prioriza SRS como fuente de verdad.
- Los puntos ambiguos/no extraíbles se registran como pendientes en lugar de asumirse.

### Próximos pasos

- Revisar manualmente diagramas JPEG y `CycleSync_diagrama_casos_de_uso.pdf` para completar actores/casos/secuencia/estados/despliegue.
- Cerrar SP-01..SP-04 con interesados.
- Definir stack, estructura de código, comandos y estrategia de pruebas antes de implementar.

## Actualización - 2026-11-26 (stack y estructura)

### Actividades realizadas

- [x] Actualizar `claude.md` con stack definido: HTML, CSS y JS puros; backend PHP; base de datos MySQL.
- [x] Definir estructura de proyecto para GitHub y despliegue en VPS (document root en `public/`, lógica en `app/`, SQL en `database/`, docs en `docs/`).
- [x] Reorganizar documentación existente: mover SRS a `docs/` y diagramas a `docs/diagramas/`.
- [x] Crear archivos base del repositorio: `.gitignore`, `README.md`.
- [x] Crear estructura base de carpetas: `app/config`, `app/controllers`, `app/models`, `app/views`, `app/helpers`, `database/migrations`, `database/seeds`, `public/assets/css`, `public/assets/js`, `public/assets/img`, `scripts`.
- [x] Crear archivos iniciales: `public/index.php`, `public/.htaccess`, `public/assets/css/app.css`, `public/assets/js/app.js`, `app/config/database.example.php`, `scripts/deploy-vps.sh`, `.gitkeep` en migrations/seeds.

### Decisiones

- Se usará stack sin frameworks: HTML/CSS/JS en frontend, PHP puro en backend, MySQL en persistencia.
- El despliegue objetivo será GitHub -> VPS mediante `git clone/pull`; el servidor web debe apuntar a `public/`.
- Las credenciales/secretos no se versionan; se incluye `app/config/database.example.php` como plantilla.
- Toda actividad futura debe registrarse en esta bitácora.

### Estado actual

- Estructura base lista para iniciar implementación.
- No hay lógica de negocio, autenticación, base de datos real ni rutas implementadas.
- El workspace aún no es repositorio Git.

### Próximos pasos

- Inicializar repositorio Git y hacer primer commit.
- Diseñar esquema MySQL basado en diagrama de clases/SRS.
- Implementar configuración de conexión PDO/MySQLi y layout base.
- Definir flujo de autenticación (registro/login) y protección de sesiones.

## Actualización - 2026-11-26 (desarrollo MVP)

### Actividades realizadas

- [x] Confirmado con usuario: usar `claude.md` como referencia (no existe `cloud.md`).
- [x] Confirmado con usuario: inicializar Git.
- [x] Confirmado con usuario: generar queries SQL según necesidades; no ejecutar cambios en MySQL local.
- [x] Confirmado con usuario: simular envíos de correo (RF-08/RF-09).
- [x] Inicializado repositorio Git en `C:\cyclesync` (`git init`, rama `main`).
- [x] Creado esquema SQL:
  - `database/migrations/001_create_database.sql`
  - `database/migrations/002_create_tables.sql` (usuarias, ciclos, fases, sintomas, entradas_diario, predicciones, recomendaciones, notificaciones, formularios_iniciales)
  - `database/seeds/001_seed_recomendaciones.sql`
- [x] Implementada base PHP MVC simple sin framework:
  - Bootstrap/config/helpers: `app/bootstrap.php`, `app/config/app.php`, `app/config/database.php`, `app/helpers/*.php`
  - Modelos: User, Cycle, Symptom, Diary, Prediction, Recommendation, Notification.
  - Controladores: Auth, Dashboard, Cycle, Diary, Recommendation, Notification.
  - Router/front controller: `public/index.php`.
- [x] Implementadas vistas HTML/CSS/JS puras:
  - Layout, home, registro/login, dashboard, ciclos/calendario, diario, recomendaciones, notificaciones.
  - Assets: `public/assets/css/app.css`, `public/assets/js/app.js` (calendario simple por JS).
- [x] Seguridad básica: sesiones, `password_hash/password_verify`, CSRF, consultas preparadas PDO, escape HTML.
- [x] Correo simulado: confirmación de cuenta y activación de recordatorios generan registros en `notificaciones` con estado `simulado`.
- [x] Predicción aproximada provisional: se genera con >=2 ciclos completos; marcada como aproximada y no médica. Pendiente ajustar por SP-01/SP-02.
- [x] README actualizado con instalación local XAMPP y despliegue GitHub->VPS.
- [x] Verificación: `php -l` ejecutado con `C:\xampp\php\php.exe` sobre todos los archivos PHP en `app/` y `public/index.php`; sin errores de sintaxis.

### Decisiones / supuestos provisionales

- **SP-01/SP-02**: se asume provisionalmente mínimo 2 ciclos completos y método de promedio simple para predicción; debe validarse.
- **SP-03**: recomendaciones seed son contenido general de bienestar, pendiente validación de fuente/contenido.
- **SP-04**: no se implementó retención/eliminación avanzada; queda pendiente política de datos.
- RF-06/RF-07 se implementan de forma inicial con estimación de fase por fecha de último ciclo (ciclo 28 días provisional) y recomendaciones por fase.
- No se ejecutaron queries en MySQL local; solo se entregaron scripts.

### Pendientes

- Ejecutar migraciones en entorno MySQL/XAMPP o VPS.
- Completar formulario inicial del diagrama de actividades (tabla creada, UI/flujo pendiente).
- Implementar CRUD completo/edición/eliminación, validaciones UX y manejo de errores de BD más detallado.
- Revisar manualmente diagramas JPEG/casos de uso y ajustar flujos.
- Preparar commit inicial y remoto GitHub cuando el usuario lo indique.

## Actualización - 2026-11-26 (configuración XAMPP y BD)

### Actividades realizadas

- [x] Confirmado por usuario: se puede usar XAMPP; **no hacer push** todavía.
- [x] Creado `app/config/database.local.php` con configuración local XAMPP por defecto (`127.0.0.1:3306`, BD `cyclesync`, usuario `root`, contraseña vacía). Archivo ignorado por `.gitignore`.
- [x] Verificado MySQL XAMPP. Inicialmente no conectaba (`10061`); se inició MySQL con `C:\xampp\mysql_start.bat`.
- [x] Ejecutadas migraciones en MySQL local:
  - `001_create_database.sql`
  - `002_create_tables.sql`
  - `001_seed_recomendaciones.sql`
- [x] Verificada creación de tablas en `cyclesync`: `ciclos`, `entradas_diario`, `fases`, `formularios_iniciales`, `notificaciones`, `predicciones`, `recomendaciones`, `sintomas`, `usuarias`.
- [x] Verificadas recomendaciones seed insertadas (4 registros). Se reinsertaron vía PDO para asegurar UTF-8 correcto en datos con acentos.

### Estado actual

- Base de datos local XAMPP creada y con esquema inicial.
- Configuración local de conexión creada (`database.local.php`), no versionada.
- No se realizaron commits/push por instrucción del usuario.

## Actualización - 2026-11-26 (cambio a despliegue VPS)

### Actividades realizadas

- [x] Registrada instrucción del usuario: **no trabajar con XAMPP ni Apache**; las pruebas se realizarán en VPS.
- [x] Se mantienen los scripts SQL y la estructura del proyecto para despliegue en VPS.
- [x] Se preparan instrucciones para crear la base de datos en el VPS (entregadas al usuario en la conversación).

### Decisiones

- Entorno objetivo de prueba/despliegue: **VPS Linux** (no XAMPP/Apache local).
- No se realizarán más acciones sobre XAMPP/Apache local salvo solicitud explícita.
- No hacer push al repositorio remoto por ahora.

### Estado actual

- Código y scripts SQL listos en el workspace.
- `app/config/database.local.php` existe solo como configuración local previa; en VPS debe crearse un `database.local.php` propio con credenciales del servidor.
- BD de producción/pruebas debe crearse en el VPS usando los scripts de `database/migrations/` y `database/seeds/`.

### Próximos pasos

- Crear BD y usuario MySQL en VPS.
- Ejecutar migraciones/seed en VPS.
- Configurar `app/config/database.local.php` en VPS.
- Configurar servidor web del VPS con document root en `public/`.

## Actualización - 2026-11-26 (incidencia Apache en VPS)

### Actividades realizadas

- [x] Usuario reportó un problema al verificar el estado de `apache2` en VPS Ubuntu y adjuntó una captura de pantalla.
- [x] No fue posible interpretar la imagen adjunta en este entorno (el modelo no soporta entrada de imagen).
- [x] Se proporcionaron comandos de diagnóstico; el usuario compartió salida de `systemctl status apache2`.
- [x] Diagnóstico: Apache2 **inició correctamente** (`Started apache2.service`). El mensaje `AH00558: Could not reliably determine the server's fully qualified domain name` es una **advertencia**, no un error bloqueante.

### Estado actual

- Apache2 activo/iniciado en VPS. Advertencia AH00558 pendiente de ajuste opcional (ServerName).

### Próximos pasos

- Configurar `ServerName` para eliminar la advertencia AH00558.
- Configurar VirtualHost apuntando document root a `public/` del proyecto CycleSync+.

## Actualización - 2026-11-26 (preparación para GitHub)

### Actividades realizadas

- [x] Confirmado que `app/config/database.local.php` está ignorado por Git y no incluido en el commit.
- [x] Agregado `.gitattributes` para normalizar EOL y marcar binarios (PDF/JPEG/DOCX).
- [x] Agregado `LICENSE` (MIT).
- [x] Actualizado `README.md` con enfoque de despliegue VPS, requisitos, aviso no médico y pasos de instalación/configuración.
- [x] Verificado que no haya secretos obvios versionados; el archivo local de BD permanece sin trackear.
- [x] Creado commit inicial local en rama `main` (`e0d3431`, "Initial MVP: CycleSync+ app"). **Sin push**.

### Estado actual

- Repositorio Git local listo para conectar remoto y pushear.
- No hay remoto configurado.
- `database.local.php` sigue ignorado.

### Próximos pasos

- Agregar remoto GitHub: `git remote add origin <URL_REPO>`.
- Push: `git push -u origin main`.

## Actualización - 2026-11-26 (consulta de visualización)

### Actividades realizadas

- [x] Usuario consultó cómo visualizar la aplicación.
- [x] Se proporcionaron instrucciones para visualizar en VPS (recomendado por el usuario) y nota sobre alternativa local con servidor PHP embebido.

## Actualización - 2026-11-26 (configuración local BD)

### Actividades realizadas

- [x] Usuario solicitó crear `app/config/database.local.php`.
- [x] Se verificó que el archivo ya existía; se actualizó su contenido para plantilla VPS (usuario `cyclesync_user`, password placeholder `CAMBIA_ESTA_PASSWORD`, comentario VPS). Archivo permanece ignorado por Git.

## Actualización - 2026-11-26 (modo demo sin BD)

### Actividades realizadas

- [x] Usuario solicitó probar la app sin base de datos para visualización.
- [x] Agregado `demo_mode` en `app/config/app.php` y helper `Database::isDemo()`.
- [x] Adaptados modelos para funcionar en modo demo usando sesión PHP (sin persistencia): `UserModel`, `CycleModel`, `SymptomModel`, `DiaryModel`, `PredictionModel`, `NotificationModel`, `RecommendationModel` (recomendaciones por defecto).
- [x] Agregado aviso visible en layout: "Modo demo activo: no se usa MySQL y los datos no se guardan de forma permanente".
- [x] Verificación sintaxis PHP (`php -l`) en archivos modificados: OK.
- [x] Commit de modo demo ya presente en `origin/main` (`05b0bd1`). Usuario reportó que `/var/www/cyclesync` no existe en VPS; se indicó clonar el repo.

## Actualización - 2026-11-29 (UI/flujo: encoding, calendario por fases, formulario inicial)

### Actividades realizadas

- [x] Corregidos textos con caracteres dañados (ej. `Iniciar sesión`, `menstruación`) en vistas/controladores clave: `layout`, `public/index.php`, `auth`, `dashboard`, `cycles`, `CycleController`, `AuthController`.
- [x] Calendario actualizado para mostrar **fases por color** además del periodo registrado: menstrual, folicular, ovulación, lútea. Se agregó leyenda y estilos CSS.
- [x] Lógica de calendario en `public/assets/js/app.js`: usa fecha de inicio/duración de ciclo (provisional, pendiente SP-02); la fase menstrual prioriza rangos registrados.
- [x] Implementado formulario inicial del diagrama de actividades:
  - `app/models/OnboardingModel.php` (upsert; soporte demo/sesión)
  - `app/controllers/OnboardingController.php` (validación, marca irregular 18-45, crea ciclo inicial, activa recordatorios simulados)
  - `app/views/onboarding/form.php`
  - Rutas/agregado en `app/bootstrap.php`, `public/index.php`, enlace en navegación.
  - Login redirige a `onboarding` para completar el flujo inicial.
- [x] Verificación sintaxis PHP en archivos modificados: OK.

### Estado actual

- Cambios listos en workspace; pendientes de commit/push para que el VPS los tome por `git pull`.
- La estimación de fases en calendario es provisional (SP-02 pendiente).

### Próximos pasos

- Verificar en navegador tras recarga forzada.

## Actualización - 2026-11-29 (corrección encoding UTF-8)

### Actividades realizadas

- [x] Se detectaron caracteres dañados (`?`) en múltiples archivos por mojibake.
- [x] Se corrigieron acentos/ñ en vistas, controladores, helpers y README usando reemplazos UTF-8.
- [x] Se agregó en `app/bootstrap.php`: `ini_set('default_charset','UTF-8')`, `mb_internal_encoding('UTF-8')` y header `Content-Type: text/html; charset=UTF-8`.
- [x] Verificación `php -l` OK en bootstrap/controladores afectados.
- [x] Commit y push realizados a `origin/main` (`a936fd1`).

## Actualización - 2026-11-29 (ajuste fino encoding y signos ¿?)

### Actividades realizadas

- [x] Corregidos signos de apertura de interrogación en formulario inicial: `¿Tomas...`, `¿Usas...`, `¿Padeces...`, `¿Tienes...`.
- [x] Corregidos acentos restantes: `cólicos` (placeholder), `ánimo/emoción` (diario/controlador), `valoración médica` (recomendaciones), `Configuración` (notificaciones), `Lútea` (controladores), `notificación/generarán` (notificaciones).
- [x] Verificado que `app.js` ya contiene `Mié` y `Sáb` en UTF-8; si el navegador muestra mal, es caché.
- [x] `php -l` OK en vistas/controladores modificados.

## Actualización - 2026-11-29 (configuración BD y salida de demo)

### Actividades realizadas

- [x] `demo_mode` cambiado a `false` en `app/config/app.php`.
- [x] Temporalmente se probaron nombres `cyclesyncBD`/`cyclesync_userBD`; luego el usuario indicó volver a los nombres originales.
- [x] Nombres finales confirmados: `cyclesync` / `cyclesync_user` en `database.example.php`, migraciones, seed y `README.md`.
- [x] Usuario creó BD/usuario en VPS, ejecutó tablas y seed, creó `database.local.php` con su contraseña y confirmó que **la app guarda información**.
- [x] Se detectó reinserción accidental del seed; se indicó limpiar recomendaciones globales duplicadas y volver a cargar el seed una sola vez.

### Estado actual

- App funcionando en VPS con MySQL real, sin modo demo.
- Persistencia verificada por el usuario.
- Contraseña real solo en `app/config/database.local.php` del VPS (ignorado por Git).

### Pendiente

- Cerrar decisiones SP-01 a SP-04 cuando se requiera lógica avanzada de predicción/fases/recomendaciones/retención.

## Actualización - 2026-11-30 (cierre de SP-01 a SP-04)

### Decisiones tomadas con la interesada

- [x] **SP-01**: predicción desde 1 ciclo con duración conocida (antes: 2 ciclos provisionales).
- [x] **SP-02**: promedio de duraciones registradas + ovulación estimada 14 días antes del próximo periodo; fases por día del ciclo y rango menstrual registrado prioritario.
- [x] **SP-03**: fuentes oficiales verificadas (OMS, CDC, MinSalud Colombia) en explicaciones de fase y recomendaciones.
- [x] **SP-04**: registros mientras la cuenta esté activa; borrado manual de registros o de cuenta, sin borrado automático.

### Archivos modificados/creados

- [x] Nuevo `docs/DECISIONES.md` con el detalle de las cuatro decisiones, fuentes y verificación en VPS.
- [x] Nuevo `app/helpers/CycleCalculator.php`: duración promedio, predicción, fase por fecha y mapa de fases del mes; `forUser()` usa el formulario inicial como ciclo de referencia si no hay ciclos.
- [x] Nuevo `app/helpers/PhaseInfo.php`: explicaciones y enlaces a fuentes oficiales.
- [x] `CycleController`: predicción con 1 ciclo y registro automático; `index()` pasa el mapa de fases al calendario.
- [x] `OnboardingController`: genera predicción al guardar el formulario inicial; corregido texto "Se generó".
- [x] `DashboardController` y `RecommendationController`: usan `CycleCalculator` + `PhaseInfo`; el dashboard calcula la predicción en lectura si aún no está guardada.
- [x] `app/models/AccountModel.php` y `app/controllers/AccountController.php`: borrado de registros y de cuenta con consultas preparadas.
- [x] Nueva vista `app/views/account/index.php`, ruta `page=account`, acciones `account.delete-data` y `account.delete-account`, enlace "Mi cuenta" en la navegación y estilo `.btn-danger`.
- [x] `helpers.php`: nueva función `source_link()` para mostrar fuentes como enlace seguro.
- [x] Vistas de dashboard, recomendaciones y calendario: explicaciones con fuente, aviso de no anticonceptivo, fin de textos "pendiente SP-02/SP-03" y fase calculada en servidor.
- [x] `public/assets/js/app.js`: el calendario consume `data-phases` calculado por PHP (misma lógica que predicciones).
- [x] `database/seeds/001_seed_recomendaciones.sql` (ahora idempotente) y nueva migración `003_actualizar_recomendaciones_sp03.sql` para la BD existente.
- [x] `README.md` y `claude.md` actualizados; corregidos caracteres `?` por acentos en README y mensajes de sesión.

### Resultado / validación

- [x] Fuentes oficiales verificadas por HTTP (WHO, CDC; MinSalud localizado en el dominio oficial).
- [x] `php -l` OK en los 18 archivos PHP modificados/creados (PHP local encontrado en `C:\xampp\php\php.exe`).
- [x] Prueba unitaria rápida de `CycleCalculator`: con inicio 2026-11-01 y ciclo de 30 días dio próximo periodo 2026-12-01, ovulación 2026-11-17, ventana 2026-11-14..2026-11-18 y fases coherentes (Menstrual/Folicular/Ovulación/Lútea). Se corrigió un desfase de 1 día en el día de ovulación del calendario.
- [x] Commit y push a `origin/main`: `f293b99` ("Cerrar SP-01 a SP-04...").
- [ ] Falta ejecutar en el VPS la migración 003 y comprobar interfaz: predicción con 1 ciclo, colores de fase, fuentes y borrado de datos.

## Actualización - 2026-12-01 (borrador formularios y color brand)

### Actividades realizadas

- [x] `app/views/cycles/index.php`: se agregaron `data-draft="cycle"` y `data-draft="symptom"` para preservar el contenido de cada formulario al guardar el otro.
- [x] `public/assets/js/app.js`: se añadió persistencia de borradores en `localStorage` por formulario (`input/change` guarda; `submit` limpia la clave del formulario enviado). El calendario se mantiene igual.
- [x] `public/assets/css/app.css`: el color del brand `CycleSync+` en la barra superior se cambió a rosa (`#e91e8c`).

### Resultado / validación

- [x] `php -l` OK en `app/views/cycles/index.php`.
- [x] Pendiente verificación visual en VPS tras copiar archivos o hacer `git pull` y recarga forzada (Ctrl+F5) por caché de JS/CSS.

## Actualización - 2026-12-01 (paleta rosa)

### Actividades realizadas

- [x] `public/assets/css/app.css`: se actualizó la paleta completa a tonos rosas (variables CSS, botones, alertas, bordes, foco de inputs y colores de fases del calendario/leyenda).
- [x] Se mantuvo el rojo de `btn-danger` dentro de la gama rosa/rojo para acciones destructivas.

### Resultado / validación

- [x] `git status` verificado antes del commit.
- [ ] Pendiente verificación visual en VPS tras `git pull` y recarga forzada (Ctrl+F5) por caché de CSS.

## Actualización - 2026-12-01 (reversión paleta)

### Actividades realizadas

- [x] `public/assets/css/app.css`: se restauró la paleta de colores original (morado/violeta) previa al cambio a rosa.

### Resultado / validación

- [x] Pendiente `git pull` en VPS y recarga forzada (Ctrl+F5) para descartar caché de CSS.

## Actualización - 2026-12-01 (navegación por meses en calendario)

### Actividades realizadas

- [x] `CycleController::index`: acepta `?month=YYYY-MM`, calcula mes anterior/siguiente, etiqueta del mes y `phaseMap` del mes seleccionado.
- [x] `CycleCalculator::phaseAt`: considera todos los rangos menstruales registrados; en meses posteriores sin ciclo registrado muestra solo la ventana estimada del próximo periodo como Menstrual y no proyecta fases indefinidamente.
- [x] `app/views/cycles/index.php`: cabecera con botones "Mes anterior/siguiente" y `data-year/data-month` para el calendario.
- [x] `public/assets/js/app.js`: renderiza el calendario según el mes recibido por dataset.
- [x] `public/assets/css/app.css`: estilos para cabecera de calendario y botones pequeños.

### Resultado / validación

- [x] `php -l` OK en controlador, helper y vista.
- [ ] Pendiente verificación visual/funcional en VPS con datos reales (meses anteriores con periodos registrados y posteriores con predicción).

## Actualización - 2026-12-02 (registro de relaciones sexuales por día en calendario)

### Actividades realizadas

- [x] Nuevo requerimiento de la usuaria: registrar si hubo relaciones sexuales por fecha y hacer visibles esos días en el calendario.
- [x] `database/migrations/004_create_registros_relaciones_sexuales.sql`: nueva tabla `registros_relaciones_sexuales` con `usuaria_id`, `fecha`, FK a `usuarias` y UNIQUE por usuaria/fecha.
- [x] `app/models/RelacionesSexualesModel.php`: consulta de fechas por rango, comprobación, alta idempotente y borrado; incluye modo demo.
- [x] `app/models/AccountModel.php`: el borrado de datos de la cuenta elimina también `registros_relaciones_sexuales`.
- [x] `app/controllers/CycleController.php`: carga las fechas de relaciones sexuales del mes visible, prepara el detalle del día y agrega `saveRelacionesSexuales()`.
- [x] `public/index.php`: nueva acción `relaciones_sexuales.save`.
- [x] `app/views/cycles/index.php`: leyenda "Relaciones sexuales", atributo `data-relaciones-sexuales-dates` y tarjeta "Detalle del día" con fecha y casilla "Hubo relaciones sexuales".
- [x] `public/assets/js/app.js`: dibuja un punto en las celdas con registro, convierte los días en botones clicables y actualiza la fecha/casilla del detalle al hacer clic.
- [x] `public/assets/css/app.css`: marcador del día, leyenda, foco visible y `scroll-margin-top` para el detalle del día.
- [x] `README.md`: se documentó la nueva migración y la funcionalidad en el estado MVP.

### Resultado / validación

- [x] `php -l` OK en modelo, controlador, vista, `AccountModel`, `bootstrap.php` e `index.php` (PHP de XAMPP).
- [x] Prueba del modelo en modo demo: alta idempotente, aislamiento por usuaria, consulta por rango y borrado.
- [x] Prueba de `saveRelacionesSexuales()` con stubs: alta, borrado, día sin registro y fecha inválida.
- [x] Prueba del calendario en navegador: 31 celdas, 2 fechas marcadas, clic en día actualiza fecha y casilla, sin errores de consola.
- [x] Prueba de integración en modo demo: registro/login, calendario, guardar y quitar relaciones sexuales con `relaciones_sexuales.save`, marcador y leyenda.
- [x] No se modificó la lógica de fases/predicción (SP-01/SP-02).
- [ ] Pendiente en VPS: `git pull`, ejecutar `004_create_registros_relaciones_sexuales.sql`, recargar con Ctrl+F5 y probar con datos reales.

## Ajuste - 2026-12-02 (terminología "relaciones sexuales")

### Actividades realizadas

- [x] Se unificó la terminología visible y técnica a "relaciones sexuales" en el módulo de registro diario.
- [x] Se renombraron la tabla (`registros_relaciones_sexuales`), la migración (`004_create_registros_relaciones_sexuales.sql`), el modelo (`RelacionesSexualesModel`), la acción (`relaciones_sexuales.save`), el método (`saveRelacionesSexuales()`), los atributos `data-*`, las clases CSS y los identificadores del formulario.
- [x] Se actualizaron los textos de interfaz, `README.md` y esta bitácora.
- [x] Se mantiene el aislamiento por cuenta y el borrado de estos registros desde "Mi cuenta".

### Resultado / validación

- [x] `php -l` OK en los archivos PHP modificados.
- [x] Prueba de integración en modo demo: guardar, marcar, desmarcar y quitar el registro.
- [ ] Pendiente en VPS: ejecutar `004_create_registros_relaciones_sexuales.sql` y verificar con datos reales.

## Actualización - 2026-12-02 (lista de estados de ánimo en el diario)

### Actividades realizadas

- [x] Se revisaron clasificaciones de emociones básicas (Ekman) y la rueda de Plutchik para definir una lista breve de estados de ánimo cotidianos, adaptada al seguimiento del ciclo. No es un instrumento clínico.
- [x] Nuevo `app/helpers/MoodOptions.php` con 12 estados: Agradecida, Alegre, Ansiosa, Cansada, Con niebla mental, Enojada, Irritable, Motivada, Neutral, Sensible, Tranquila y Triste.
- [x] `app/views/diary/index.php`: el campo de texto "Estado de ánimo" se reemplazó por una lista desplegable obligatoria con opción inicial "Selecciona un estado".
- [x] `app/controllers/DiaryController.php`: se valida en el servidor que el estado recibido pertenezca a la lista; si no, se muestra un error y no se guarda.
- [x] `app/bootstrap.php`: se carga el nuevo helper `MoodOptions.php`.
- [x] Se ajustó el placeholder de "Emoción" para orientar ejemplos más específicos.
- [x] `README.md`: se documentó que el estado de ánimo se elige desde una lista.

### Resultado / validación

- [x] `php -l` OK en `MoodOptions.php`, `bootstrap.php`, `DiaryController.php` y la vista del diario.
- [x] Prueba del helper: 12 opciones; acepta `Alegre` y rechaza `alegre` y `estable`.
- [x] Prueba de renderizado de la vista: 13 etiquetas `<option>` (12 estados + opción inicial), `<select required>` presente y opción "Con niebla mental" visible.
- [x] No se requiere migración: `entradas_diario.estado_animo` es `VARCHAR(50)` y admite los textos de la lista.
- [ ] Pendiente en VPS: `git pull` y recarga forzada (Ctrl+F5); las entradas antiguas con texto libre se siguen mostrando sin cambios.

## Actualización - 2026-12-02 (proyección del ciclo anterior y posterior en el calendario)

### Actividades realizadas

- [x] Se ajustó `CycleCalculator::phaseAt()` para aceptar un modo de proyección usado solo por el calendario.
- [x] El calendario ahora estima un ciclo completo inmediatamente antes del primer registro y uno inmediatamente después del último, con sus fases Menstrual, Folicular, Ovulación y Lútea.
- [x] La proyección se limita a esos dos ciclos contiguos para no inventar ciclos indefinidos hacia el pasado o el futuro.
- [x] `CycleCalculator::phaseMap()` activa la proyección al construir el mapa mensual del calendario.
- [x] El dashboard y las recomendaciones conservan el cálculo anterior: no se modificó su comportamiento.
- [x] Se actualizó el texto explicativo del calendario, `README.md` y `docs/DECISIONES.md`.

### Resultado / validación

- [x] `php -l` OK en `CycleCalculator.php` y la vista del calendario.
- [x] Prueba con un ciclo del 2026-11-01 al 2026-11-05 y duración de 28 días:
  - Octubre: ciclo anterior desde el 4 (menstrual 4-8, ovulación 18, lútea 19-31); el 1-3 queda fuera.
  - Noviembre: menstrual 1-5, ovulación 15, lútea 16-28 e inicio del ciclo siguiente el 29.
  - Diciembre: ciclo siguiente completo hasta el 26; desde el 27 ya no se proyecta.
  - Enero 2027: sin fases, fuera del ciclo posterior.
- [x] Prueba con datos equivalentes provenientes solo del formulario inicial: mismo resultado.
- [x] Prueba de regresión: el dashboard sin proyección sigue devolviendo `null` para una fecha fuera del próximo periodo; un rango menstrual registrado se sigue mostrando aunque no haya duración de ciclo.
- [ ] Pendiente en VPS: `git pull`, recarga forzada y verificación visual de los meses anterior y posterior con datos reales.

## Actualización - 2026-12-02 (validación de solapamientos y fechas futuras)

### Actividades realizadas

- [x] `Validator::isFutureDate()`: nueva validación reutilizable para rechazar fechas posteriores a hoy.
- [x] `CycleModel::findOverlap()`: detecta si el rango de un nuevo ciclo se superpone con otro ciclo de la misma usuaria. Un ciclo sin fecha de fin ocupa solo su día de inicio.
- [x] `CycleController::store()`: rechaza fechas de inicio o fin futuras y rangos que se solapen con ciclos ya registrados; muestra el rango existente en el mensaje.
- [x] `OnboardingController::store()`: rechaza una fecha de último periodo futura.
- [x] `DiaryController::store()`, `storeSymptom()` y `saveRelacionesSexuales()`: rechazan fechas futuras.
- [x] Vistas de ciclos, diario y formulario inicial: se agregó `max="<?= date('Y-m-d') ?>"` a los campos de fecha.
- [x] `CycleController::index()`: si la fecha seleccionada por URL es futura, se reemplaza por la fecha actual.
- [x] Las proyecciones del calendario se recalculan en cada carga a partir de los ciclos registrados y la duración promedio; se verificó que al agregar un ciclo anterior, posterior o intermedio no se solape con las fechas registradas.

### Resultado / validación

- [x] `php -l` OK en `Validator.php`, `CycleModel.php`, controladores de ciclos/diario/onboarding y vistas modificadas.
- [x] Pruebas de `findOverlap()`: solape en el último día, solape al iniciar dentro de un rango, mismo día de inicio, rango que abarca un inicio sin fin, huecos permitidos y aislamiento por usuaria.
- [x] Pruebas de fechas: hoy permitido, mañana rechazado y fecha inválida no clasificada como futura.
- [x] Pruebas de recálculo: al agregar un ciclo anterior, el nuevo rango menstrual empieza en la fecha registrada y el día previo queda en la fase anterior; al agregar uno posterior, la nueva proyección empieza después de su fin; al agregar uno intermedio, no se solapa con los ciclos vecinos.
- [x] No se requiere migración de base de datos.
- [ ] Pendiente en VPS: `git pull`, recarga forzada y prueba manual de un rango solapado y de una fecha futura.

## Actualización - 2026-12-02 (fin del periodo en formulario inicial y diario plegable)

### Actividades realizadas

- [x] `app/views/onboarding/form.php`: se agregó el campo opcional "Fecha de fin del último periodo" y se renombró el inicio como "Fecha de inicio del último periodo".
- [x] El formulario inicial ahora precarga los datos guardados y la fecha de fin del ciclo creado desde el formulario, para evitar sobrescribirlos al volver a abrirlo.
- [x] `OnboardingController::store()`: valida que la fecha de fin sea válida, no futura y no anterior al inicio; calcula la duración del periodo de forma inclusiva y la guarda en el ciclo inicial.
- [x] `CycleModel::update()`: permite actualizar el ciclo inicial creado desde el formulario cuando es el único ciclo de la cuenta; así los cambios de fechas se reflejan en calendario, predicción y dashboard sin duplicar registros.
- [x] `app/views/diary/index.php`: cada entrada se muestra como un bloque plegable con la fecha como título; al pulsarla se despliega el estado de ánimo, la emoción y la nota.
- [x] `public/assets/css/app.css`: estilos del diario plegable; la nota conserva saltos de línea, ajusta palabras largas y tiene altura máxima con desplazamiento vertical para que el recuadro no crezca indefinidamente.

### Resultado / validación

- [x] `php -l` OK en `OnboardingController.php`, `CycleModel.php`, vista del formulario inicial y vista del diario.
- [x] Pruebas de `CycleModel::update()` en modo demo: actualiza fechas y duraciones del ciclo inicial y no modifica ciclos de otra usuaria.
- [x] Prueba de renderizado del formulario: precarga inicio, fin, duración, síntomas y casillas desde los datos existentes.
- [x] Prueba de renderizado del diario: dos entradas plegables, fecha como título, nota larga conservada y texto "Sin nota." cuando corresponde.
- [x] No se requiere migración de base de datos: la fecha de fin se guarda en `ciclos.fecha_fin` y la duración en `ciclos.duracion_dias`.
- [ ] Pendiente en VPS: `git pull`, recarga forzada y prueba manual del formulario inicial con fecha de fin y del diario con una nota larga.

## Actualización - 2026-12-02 (confirmación de salida, sección activa y formulario inicial único)

### Actividades realizadas

- [x] `app/views/layout.php`: el enlace "Formulario inicial" se eliminó de la navegación principal.
- [x] La navegación resalta la sección actual con la clase `active` y `aria-current="page"`; se añadió el estilo correspondiente en `public/assets/css/app.css`.
- [x] El botón "Salir" abre un recuadro de confirmación antes de cerrar la sesión. Se implementó con `<dialog>` en `layout.php` y un manejador en `public/assets/js/app.js`, con confirmación nativa como respaldo.
- [x] `OnboardingController::show()`: si la cuenta ya completó el formulario inicial o ya tiene ciclos registrados, redirige al dashboard; el formulario deja de ser un apartado permanente.
- [x] `AuthController::login()`: las cuentas con formulario inicial completado o con ciclos registrados entran directo al dashboard; las cuentas nuevas sin datos pasan al formulario inicial.
- [x] La fecha de fin del último periodo ahora es obligatoria en el formulario inicial, tanto en el atributo `required` del campo como en la validación del servidor.
- [x] Se actualizaron los textos de ayuda del formulario y el estado funcional del `README.md`.

### Resultado / validación

- [x] `php -l` OK en `layout.php`, `OnboardingController.php`, `AuthController.php` y la vista del formulario inicial.
- [x] Prueba de renderizado del formulario: el campo de fecha de fin tiene `required` y ya no aparece como opcional.
- [x] No se requiere migración de base de datos.
- [ ] Pendiente en VPS: `git pull`, recarga forzada y prueba manual del cierre de sesión, la sección activa y el alta de una cuenta nueva hasta completar el formulario inicial.

## Actualización - 2026-12-02 (rediseño visual "Atardecer")

### Actividades realizadas

- [x] `public/assets/css/app.css`: reescritura completa del estilo con paleta cálida centralizada en variables CSS (durazno `#FFB59E`, coral `#F2787A`, lavanda `#CDB4DB`, fondo `#FFF8F3`, texto `#5B2A4E`, secundario `#7D6473`, dorado `#E9C46A`). Se eliminaron bordes grises y se usaron bordes de 24 a 32 px con sombras de tinte coral.
- [x] Tipografía con Google Fonts: Fraunces para títulos y Nunito para texto. Sin frameworks ni dependencias nuevas.
- [x] Fondo con blobs orgánicos difuminados y animación suave `blobFloat`; animaciones de entrada `rise` escalonadas, anillo animado y elevación al pasar el cursor. Todo respeta `prefers-reduced-motion`.
- [x] `app/views/layout.php`: precarga de fuentes, marca con flor, enlace "Saltar al contenido", `body` con clase por página, `main` con `id="main-content"` y metadescripción.
- [x] `app/views/dashboard/index.php`: diseño bento con "Resumen" como tarjeta grande degradada y saludo "Hola, {nombre} 🌸". El texto "Fase estimada" se reemplazó por un anillo SVG del ciclo con color por fase, marcador del día actual y "Día X" más la fase al centro.
- [x] "Próximo periodo" como cuenta regresiva grande con la fecha pequeña debajo; ovulación y ventana fértil como chips; síntomas recientes con emoji y puntos de intensidad; diario reciente con emoji; estados vacíos cálidos.
- [x] Se restilizaron Ciclos y calendario (incluida la leyenda de fases y relaciones sexuales), Diario, Recomendaciones, Notificaciones, Mi cuenta, las pantallas de login y registro, el formulario inicial y la portada.
- [x] No se modificaron controladores, modelos, consultas, rutas ni nombres de campos. El anillo usa `$latestCycle`, `$prediction` y `$phase`; la geometría se calcula solo para presentación.
- [x] Se conservaron las clases del calendario (`cal-day`, `phase-*`, `has-relaciones-sexuales`) y la estructura `details`/`summary` del diario (`diary-entry`, `diary-summary`, `diary-note`).

### Resultado / validación

- [x] `php -l` sin errores en `layout.php`, dashboard, ciclos, diario, recomendaciones, notificaciones, cuenta, login, registro, formulario inicial y portada.
- [x] Llaves CSS balanceadas (236 aperturas y 236 cierres) y `git diff --check` sin observaciones.
- [x] Prueba de renderizado con datos de ejemplo: 35 casos OK; se conservan los formularios, acciones, campos, `required`, calendario y notas largas.
- [x] Prueba en navegador de escritorio y en ancho móvil de 390 px sin desbordamiento horizontal; calendario y tarjetas se adaptan.
- [x] Lighthouse: accesibilidad 100, buenas prácticas 100 y SEO 100 en dashboard, ciclos, diario, recomendaciones, notificaciones, cuenta y login.
- [x] El modo demo se activó solo para la verificación visual y se revirtió a `false`.
- [ ] Pendiente en VPS: `git pull`, recarga forzada y revisión visual en Chrome, Firefox y Edge.

## Actualización - 2026-12-02 (textos de interfaz sin códigos internos ni "simulado")

### Actividades realizadas

- [x] `app/views/account/index.php`: se quitó la referencia interna "(SP-04)" del texto visible.
- [x] `app/views/notifications/index.php` y `app/views/onboarding/form.php`: se eliminó la palabra "simulados" de las etiquetas de recordatorios.
- [x] `app/views/notifications/index.php`: el historial ya no muestra el estado interno tal cual (`simulado`); traduce tipos y estados a etiquetas legibles y omite los estados no reconocidos. Los envíos reales futuros mostrarán "Enviada" o "Programada" sin tocar la vista.
- [x] `AuthController`, `NotificationController` y `OnboardingController`: se quitaron las menciones a simulación de los mensajes y cuerpos de notificación visibles; ahora se redactan como notificaciones reales.
- [x] No se implementó el envío real de correo; los estados internos (`simulado`) y el canal se conservan en la base de datos para no falsear el envío.

### Resultado / validación

- [x] `php -l` OK en las vistas y controladores modificados.
- [x] Prueba de renderizado: 40 casos OK, incluida la ausencia de "simulado" y de códigos SP en las páginas visibles.
- [x] Sin cambios de lógica, rutas, consultas ni campos. No se requiere migración de base de datos.
