-- CycleSync+ - registros de relaciones sexuales por fecha
-- Un registro por usuaria y fecha; la ausencia de fila significa que no se registraron relaciones sexuales.

USE cyclesync;

CREATE TABLE IF NOT EXISTS registros_relaciones_sexuales (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuaria_id INT UNSIGNED NOT NULL,
  fecha DATE NOT NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_registros_relaciones_sexuales_usuaria FOREIGN KEY (usuaria_id) REFERENCES usuarias(id) ON DELETE CASCADE,
  UNIQUE KEY uq_registros_relaciones_sexuales_usuaria_fecha (usuaria_id, fecha),
  KEY idx_registros_relaciones_sexuales_fecha (fecha)
) ENGINE=InnoDB;
