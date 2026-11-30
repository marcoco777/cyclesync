# Preferencias y contexto del proyecto - CycleSync+

Este archivo centraliza el contexto, convenciones y reglas de trabajo para agentes/personas que colaboren en el proyecto.

## 1. Resumen del proyecto

- **Nombre**: CycleSync+ (en documentos también aparece como CycleSync).
- **Tipo**: Aplicación digital para seguimiento personal del ciclo menstrual.
- **Propósito**: Permitir registrar y comprender el ciclo menstrual, relacionar registros físicos/emocionales con información educativa y recomendaciones de bienestar.
- **Estado actual del workspace**: Documentación organizada y estructura base preparada para desarrollo web; aún no hay implementación funcional ni repositorio Git inicializado.

## 2. Fuentes de verdad

Usar estos artefactos como referencia principal:

- `docs/SRS entregable cycleSync.docx`: requisitos, alcance, usuarios, RF/RNF, restricciones y decisiones pendientes.
- `docs/diagramas/DiagramaDeClasesCycleSync.pdf`: modelo de dominio (entidades, atributos, relaciones).
- `docs/diagramas/Diagrama de actividades Cycle sync.pdf`: flujo de registro, primer uso, validaciones y notificaciones.
- `docs/diagramas/Diagrama de secuencia proyecto.jpeg`, `docs/diagramas/Diagrama de estados proyecto.jpeg`, `docs/diagramas/Diagrama de despliegue proyecto.jpeg`: existen en el workspace; no fueron interpretables automáticamente por el modelo actual. Revisarlos manualmente si se requiere detalle visual.
- `docs/diagramas/CycleSync_diagrama_casos_de_uso.pdf`: existe, pero no se pudo extraer texto; revisar manualmente.

**Regla**: ante ambigüedad, priorizar el SRS. Si hay conflicto o decisión abierta, registrarla en `bitacora.md` y no inventar comportamiento crítico.

## 3. Usuarios y actores

- **Usuaria**: crea cuenta, inicia sesión, registra ciclo/síntomas/emociones, consulta calendario/fases/predicciones/recomendaciones, configura recordatorios.
- **Sistema de correo electrónico**: envía confirmación de cuenta y recordatorios/notificaciones del ciclo cuando la usuaria los activa.

## 4. Alcance

### Incluye

- Registro de inicio/fin de menstruación, duración del ciclo y síntomas físicos.
- Calendario interactivo con detalle por día e identificación de fases estimadas.
- Predicción aproximada del próximo periodo basada en ciclos registrados.
- Diario emocional privado por fecha.
- Información educativa sobre fases/cambios hormonales.
- Detección de patrones y recomendaciones personalizadas de bienestar/autocuidado.
- Cuenta por correo electrónico, inicio de sesión y configuración de recordatorios.

### No incluye

- Diagnóstico médico ni sustitución de valoración profesional.
- Prescripción de tratamientos o medicamentos.
- Integración con dispositivos externos de salud.
- Publicación de información personal.

## 5. Requerimientos funcionales (resumen SRS)

| ID | Prioridad | Resumen | Criterio de aceptación clave |
|---|---|---|---|
| RF-01 | Must | Registrar inicio/fin de menstruación, duración y síntomas físicos. | Al guardar fechas, calendario muestra días y duración; se pueden añadir síntomas por fecha. |
| RF-02 | Must | Visualizar ciclo en calendario interactivo. | Al seleccionar mes, muestra días menstruales y permite abrir detalle del día. |
| RF-03 | Must | Predicción aproximada del próximo periodo. | Criterio SRS original: >= 2 ciclos completos. **SP-01 cerrado**: se muestra desde 1 ciclo con duración conocida, marcada como aproximada. |
| RF-04 | Must | Diario emocional privado por fecha. | Entradas guardadas/consultables por fecha; otra cuenta no puede verlas. |
| RF-05 | Should | Detectar patrones entre síntomas, emociones y fases estimadas. | Con registros suficientes, muestra al menos un patrón asociado a fechas. |
| RF-06 | Must | Identificar y mostrar fase estimada del ciclo. | Para fecha cubierta por ciclo registrado, muestra fase estimada y explicación. |
| RF-07 | Should | Recomendaciones personalizadas de bienestar/autocuidado. | Recomendaciones relacionadas con registros o fase estimada. |
| RF-08 | Must | Crear cuenta con correo electrónico. | Correo válido no registrado crea cuenta; inválido/duplicado muestra mensaje y no duplica. |
| RF-09 | Could | Configurar recordatorios/notificaciones del ciclo. | Se pueden activar/desactivar; si están desactivados no se generan notificaciones. |
| RF-10 | Must | Iniciar sesión con cuenta existente. | Cuenta existente permite ingresar sin proceso de creación. |

## 6. Requerimientos no funcionales (resumen SRS)

| ID | Atributo | Métrica | Verificación |
|---|---|---|---|
| RNF-01 | Rendimiento | Calendario y predicciones responden en <= 5 s en >= 90% de solicitudes. | Prueba de carga, p90 <= 5 s. |
| RNF-02 | Seguridad | Ninguna usuaria puede consultar/modificar datos de otra cuenta. | Pruebas cruzadas entre cuentas; todas denegadas. |
| RNF-03 | Usabilidad | Funciones principales usables en pantallas >= 360 px sin scroll horizontal. | Revisar en 360, 768 y 1280 px. |
| RNF-04 | Compatibilidad | Funciona en 2 últimas versiones estables de Chrome, Firefox y Edge. | Pruebas funcionales en navegadores objetivo. |
| RNF-05 | Confiabilidad | Registros confirmados no se pierden al reiniciar servidor. | Guardar, reiniciar servicio y verificar persistencia. |

## 7. Modelo de dominio (diagrama de clases)

Entidades extraídas del diagrama:

- **Usuaria**: `nombre`, `id`, `correo`, `contrasena`, `recordatoriosActivos`; acciones: iniciar sesión, crear cuenta, registrar ciclo, registrar emoción, activar recordatorio.
- **Ciclo**: `fechaInicio`, `fechaFin`, `duracion` (derivada); `calcularDuracion()`. Se divide en fases; tiene síntomas; genera predicción; recibe recomendaciones.
- **Fase**: `nombre`, `fechaInicio`, `fechaFin`, `explicacion`.
- **Sintoma**: `fecha`, `intensidad`, `tipoSintoma`.
- **EntradaDiario**: `fecha`, `estadoAnimo`, `emocion`, `nota`.
- **Prediccion**: `fechaProximoPeriodo`, `fechaOvulacion`, `ventanaFertil`; `generarPrediccion()`.
- **Recomendacion**: `contenido`, `categoria`, `faseObjetivo`.

Relaciones clave observadas: Usuaria 1..* Ciclo, Ciclo 1..* Fase, Ciclo 1..* Sintoma, Usuaria 1..* EntradaDiario, Ciclo 1..* Prediccion, Ciclo 0..* Recomendacion.

## 8. Flujo inicial (diagrama de actividades)

- Registro: solicitar credenciales (correo, usuario, edad), validar; si correctas, enviar correo de confirmación.
- Inicio de sesión tras registro/cuenta existente.
- Formulario inicial: fecha último periodo, duración ciclo (18-45 = normal), síntomas, medicamento, método anticonceptivo, trastorno hormonal, vida sexual activa.
- Si ciclo fuera de 18-45 días, marcar como irregular.
- Opción de activar notificaciones; si activa, enviar recordatorios por correo.
- Generar pronóstico y mostrar resumen/recomendaciones.

## 9. Restricciones, supuestos y decisiones SRS

### Restricciones/supuestos SRS

- Requiere conexión a internet para sincronizar/consultar información de cuenta.
- Cada usuaria solo accede a su propio perfil y registros privados.
- Predicciones son estimaciones, no diagnóstico médico.
- Usuaria registra fechas periódicamente para seguimiento útil.
- Cuenta creada con correo válido; usuaria mantiene correo actualizado.
- Recomendaciones basadas en datos ingresados; orientación general de bienestar.

### Decisiones SRS cerradas (2026-11-30)

Detalle y fuentes en `docs/DECISIONES.md`.

- **SP-01 (cerrada)**: predicción desde **1 ciclo** con duración conocida. Afecta RF-03, RF-05.
- **SP-02 (cerrada)**: duración promedio + ovulación estimada 14 días antes del próximo periodo; fases por día del ciclo. Afecta RF-03, RF-06.
- **SP-03 (cerrada)**: textos propios con fuentes oficiales citadas (OMS, CDC, MinSalud Colombia). Afecta RF-06, RF-07.
- **SP-04 (cerrada)**: registros mientras la cuenta esté activa; la usuaria puede borrar registros o su cuenta desde "Mi cuenta". Sin borrado automático. Afecta RF-04, RNF-02, RNF-05.

## 10. Stack técnico definido

- **Frontend**: HTML, CSS y JavaScript puros (sin frameworks).
- **Backend**: PHP puro.
- **Base de datos**: MySQL (base de datos relacional).
- **Servidor/entorno objetivo**: VPS Linux con servidor web compatible con PHP, HTTPS y acceso a internet.
- **Cliente**: Chrome/Firefox/Edge; PC o celular con ancho >= 360 px.

## 11. Estructura del proyecto y despliegue

Estructura base organizada para GitHub y despliegue en VPS:

```text
CycleSync/
├── .gitignore
├── README.md
├── claude.md
├── bitacora.md
├── app/
│   ├── config/          # Configuración (DB, entorno; no versionar secretos)
│   ├── controllers/     # Controladores PHP
│   ├── models/          # Modelos/acceso a datos MySQL
│   ├── views/           # Vistas/plantillas PHP o HTML
│   └── helpers/         # Utilidades, validaciones, respuestas
├── database/
│   ├── migrations/      # Scripts SQL de estructura
│   └── seeds/           # Datos iniciales opcionales
├── docs/
│   ├── SRS entregable cycleSync.docx
│   └── diagramas/
├── public/              # Document root del servidor web
│   ├── index.php        # Punto de entrada
│   ├── .htaccess        # Reglas Apache (si aplica)
│   └── assets/
│       ├── css/
│       ├── js/
│       └── img/
└── scripts/             # Scripts de despliegue/utilidad
```

### Flujo GitHub -> VPS

- **GitHub**: alojar el código fuente y documentación; no subir credenciales, `.env`, ni datos sensibles.
- **VPS**: clonar o hacer `git pull` del repositorio en el servidor.
- **Document root**: apuntar el servidor web (Apache/Nginx) a `public/`.
- **Configuración**: crear en el VPS el archivo de configuración/variables de entorno con credenciales MySQL; nunca versionarlo.
- **Base de datos**: ejecutar migraciones SQL en MySQL del VPS antes de exponer la app.
- **Permisos**: asegurar permisos mínimos para archivos; directorios de escritura solo donde sea necesario.

## 12. Convenciones y reglas de trabajo

- **Idioma**: Español por defecto en documentación y comunicación.
- **Stack fijo**: HTML, CSS, JS puros; backend PHP; base de datos MySQL. No introducir frameworks salvo solicitud explícita.
- **Cambios**: pequeños, trazables y consistentes con SRS/diagramas.
- **Privacidad**: tratar datos de ciclo, síntomas y diario emocional como sensibles; aplicar aislamiento por cuenta.
- **Seguridad**: usar consultas preparadas (PDO/MySQLi), validar/sanitizar entrada, proteger sesiones, no exponer secretos.
- **No inventar**: no asumir diagnósticos médicos, fuentes clínicas ni lógica de predicción no definida; marcar como pendiente.
- **Bitácora**: registrar **todas** las actividades realizadas en `bitacora.md` (fecha, acción, archivos, resultado/pendientes).
- **Antes de implementar**: validar diseño contra SRS/diagramas y decisiones SP pendientes.

## 13. Pendientes para completar este archivo

- Extraer detalles visuales de diagramas de secuencia, estados, despliegue y casos de uso (revisión manual o conversión a formato legible).
- [x] Cerrar decisiones SP-01 a SP-04 con interesados (ver `docs/DECISIONES.md`).
- Definir política de privacidad y manejo de consentimiento (retención/eliminación ya definida en SP-04).
- Definir convenciones PHP/JS/CSS (nombres, formato, estructura de respuestas API).
- Definir comandos de despliegue y checklist de verificación en VPS.
