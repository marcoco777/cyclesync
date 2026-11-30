-- CycleSync+ - SP-03: actualizar recomendaciones globales ya cargadas a fuentes oficiales.
-- Ejecutar UNA VEZ en la BD existente. Para una BD nueva basta ejecutar el seed 001.

USE cyclesync;

UPDATE recomendaciones
SET contenido = 'Usa materiales menstruales que te resulten cómodos y mantén hábitos de higiene con agua y jabón. Si el dolor es intenso, el sangrado es muy abundante o afecta tu rutina, busca valoración de salud.',
    fuente = 'https://www.minsalud.gov.co/sites/rid/Lists/BibliotecaDigital/RIDE/VS/PP/estrategia-intersectorial-salud-cuidado-menstrual.pdf'
WHERE usuaria_id IS NULL AND ciclo_id IS NULL AND fase_objetivo = 'Menstrual';

UPDATE recomendaciones
SET contenido = 'El ciclo está regulado por hormonas y cada persona lo vive de forma distinta. Mantener hábitos regulares de sueño, alimentación y movimiento puede ayudarte a sentirte bien.',
    fuente = 'https://www.who.int/news-room/fact-sheets/detail/menstrual-health'
WHERE usuaria_id IS NULL AND ciclo_id IS NULL AND fase_objetivo = 'Folicular';

UPDATE recomendaciones
SET contenido = 'Los días fértiles pueden variar entre personas: esta estimación no es un método anticonceptivo. Si deseas evitar un embarazo, consulta opciones de anticoncepción con personal de salud.',
    fuente = 'https://www.cdc.gov/contraception/about/'
WHERE usuaria_id IS NULL AND ciclo_id IS NULL AND fase_objetivo = 'Ovulación';

UPDATE recomendaciones
SET contenido = 'Presta atención a cambios de ánimo o malestares. Si son intensos o interfieren con tus actividades, coméntalo con un profesional de salud. Mantener rutinas de sueño y movimiento puede ser útil.',
    fuente = 'https://www.who.int/news-room/fact-sheets/detail/menstrual-health'
WHERE usuaria_id IS NULL AND ciclo_id IS NULL AND fase_objetivo = 'Lútea';
