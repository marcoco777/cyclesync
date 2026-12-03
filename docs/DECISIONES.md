# Decisiones pendientes del SRS (cerradas)

Fecha: 2026-11-30. Decisiones tomadas con la interesada responsable del proyecto.
Estas decisiones cierran SP-01 a SP-04 del SRS y sustituyen las implementaciones provisionales.

| ID | Decisión | Afecta |
|---|---|---|
| SP-01 | Mostrar la predicción desde **1 ciclo**, siempre que se conozca la duración del ciclo (registrada en el ciclo o en el formulario inicial). Si solo hay un ciclo sin duración, se pide ese dato. | RF-03, RF-05 |
| SP-02 | **Promedio de duraciones registradas + ovulación estimada 14 días antes del próximo periodo.** Próximo periodo = último inicio + promedio. Fases por día del ciclo: menstrual (rango registrado o duración estimada del sangrado), folicular, ovulación (día calculado) y lútea. | RF-03, RF-06 |
| SP-03 | Textos propios de bienestar **con fuentes oficiales citadas**: OMS, CDC y MinSalud Colombia. Sin afirmaciones de diagnóstico. | RF-06, RF-07 |
| SP-04 | **Conservar registros mientras la cuenta esté activa**, sin borrado automático. La usuaria puede eliminar sus registros o su cuenta desde "Mi cuenta"; el borrado de cuenta elimina todos los datos en cascada. | RF-04, RNF-02, RNF-05 |

## SP-01 y SP-02: cálculo

Implementado en `app/helpers/CycleCalculator.php` y usado por dashboard, recomendaciones, calendario y registro de ciclos.

- Duración efectiva del ciclo: promedio de `duracion_ciclo_dias` de los ciclos y del formulario inicial; si no hay valores, se deriva de la diferencia entre fechas de inicio consecutivas.
- Duración del sangrado: promedio de los rangos `fecha_inicio`–`fecha_fin` registrados; si no hay rangos, convención operativa de 5 días. **La fecha registrada siempre gana** sobre la convención.
- Próximo periodo: `último inicio + duración promedio` (redondeada a días enteros).
- Ovulación estimada: `próximo periodo - 14 días`. Ventana fértil orientativa: 3 días antes y 1 día después de esa fecha.
- Fase de una fecha: se toma el ciclo registrado más reciente con inicio menor o igual a la fecha; si la fecha cae en un rango de menstruación registrado, la fase es Menstrual. En caso contrario se calcula el día del ciclo por módulo de la duración promedio.
- Calendario: además de los periodos registrados, se estima un ciclo completo inmediatamente anterior al primer registro y uno inmediatamente posterior al último, para que los meses contiguos no queden vacíos. El dashboard y las recomendaciones mantienen el cálculo sin esa proyección adicional.
- Registro de ciclos: se rechazan fechas futuras y rangos de sangrado que se superpongan con otro ciclo de la misma cuenta.

**Límite importante**: la ovulación y la ventana fértil son estimaciones de calendario. No son un método anticonceptivo y no sirven para evitar un embarazo. Ver `docs/DECISIONES.md` y los avisos en la interfaz.

## SP-03: fuentes

Verificadas el 2026-11-30. Se muestran como enlace en explicaciones de fase y recomendaciones.

- OMS, *Menstrual health*: https://www.who.int/news-room/fact-sheets/detail/menstrual-health
- CDC, *Contraception and Birth Control Methods* (métodos basados en fertilidad): https://www.cdc.gov/contraception/about/
- MinSalud Colombia, *Estrategia intersectorial para la promoción de la salud y cuidado menstrual*: https://www.minsalud.gov.co/sites/rid/Lists/BibliotecaDigital/RIDE/VS/PP/estrategia-intersectorial-salud-cuidado-menstrual.pdf

Las explicaciones viven en `app/helpers/PhaseInfo.php`; el texto de recomendaciones en `database/seeds/001_seed_recomendaciones.sql` (nuevas instalaciones) y en `database/migrations/003_actualizar_recomendaciones_sp03.sql` (BD existente).

## SP-04: retención y borrado

- No hay tarea programada ni borrado automático: los registros permanecen mientras la cuenta esté activa.
- "Mi cuenta" (`app/views/account/index.php`) ofrece dos acciones con confirmación y token CSRF:
  1. **Eliminar mis registros**: borra ciclos, fases, síntomas, predicciones, recomendaciones personales, notificaciones, diario y formulario inicial; la cuenta sigue activa.
  2. **Eliminar mi cuenta**: borra todo y cierra la sesión.
- Implementado en `app/models/AccountModel.php` y `app/controllers/AccountController.php`. Se usan consultas preparadas y las claves foráneas existentes en `002_create_tables.sql` (`ON DELETE CASCADE` / `SET NULL`).

## Verificación pendiente en el VPS

Tras `git pull origin main`, ejecutar una sola vez:

```bash
cd /var/www/cyclesync
mysql -u root -p < database/migrations/003_actualizar_recomendaciones_sp03.sql
sudo apache2ctl configtest && sudo systemctl reload apache2
```

Luego comprobar en la interfaz: predicción con 1 ciclo, colores de fase en calendario, fuentes en recomendaciones y las dos opciones de borrado en "Mi cuenta".
