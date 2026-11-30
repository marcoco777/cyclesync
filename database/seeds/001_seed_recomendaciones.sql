-- CycleSync+ - recomendaciones generales con fuentes oficiales (SP-03).
-- Inicialmente se cargaron 4 filas duplicadas por error; este seed es idempotente.

USE cyclesync;

DELETE FROM recomendaciones WHERE usuaria_id IS NULL AND ciclo_id IS NULL;

INSERT INTO recomendaciones (usuaria_id, ciclo_id, fase_objetivo, categoria, contenido, fuente) VALUES
(NULL, NULL, 'Menstrual', 'Autocuidado', 'Usa materiales menstruales que te resulten cómodos y mantén hábitos de higiene con agua y jabón. Si el dolor es intenso, el sangrado es muy abundante o afecta tu rutina, busca valoración de salud.', 'https://www.minsalud.gov.co/sites/rid/Lists/BibliotecaDigital/RIDE/VS/PP/estrategia-intersectorial-salud-cuidado-menstrual.pdf'),
(NULL, NULL, 'Folicular', 'Bienestar', 'El ciclo está regulado por hormonas y cada persona lo vive de forma distinta. Mantener hábitos regulares de sueño, alimentación y movimiento puede ayudarte a sentirte bien.', 'https://www.who.int/news-room/fact-sheets/detail/menstrual-health'),
(NULL, NULL, 'Ovulación', 'Bienestar', 'Los días fértiles pueden variar entre personas: esta estimación no es un método anticonceptivo. Si deseas evitar un embarazo, consulta opciones de anticoncepción con personal de salud.', 'https://www.cdc.gov/contraception/about/'),
(NULL, NULL, 'Lútea', 'Autocuidado', 'Presta atención a cambios de ánimo o malestares. Si son intensos o interfieren con tus actividades, coméntalo con un profesional de salud. Mantener rutinas de sueño y movimiento puede ser útil.', 'https://www.who.int/news-room/fact-sheets/detail/menstrual-health');
