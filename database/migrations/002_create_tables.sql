-- CycleSync+ - esquema base
-- Basado en SRS y diagrama de clases. Revisar SP-01..SP-04 antes de lógica avanzada.

USE cyclesyncBD;

CREATE TABLE IF NOT EXISTS usuarias (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(190) NOT NULL,
  contrasena_hash VARCHAR(255) NOT NULL,
  edad TINYINT UNSIGNED NULL,
  recordatorios_activos TINYINT(1) NOT NULL DEFAULT 0,
  correo_confirmado TINYINT(1) NOT NULL DEFAULT 0,
  token_confirmacion VARCHAR(64) NULL,
  confirmado_en DATETIME NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_usuarias_correo (correo),
  KEY idx_usuarias_token_confirmacion (token_confirmacion)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ciclos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuaria_id INT UNSIGNED NOT NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE NULL,
  duracion_dias TINYINT UNSIGNED NULL,
  duracion_ciclo_dias TINYINT UNSIGNED NULL,
  es_irregular TINYINT(1) NOT NULL DEFAULT 0,
  notas TEXT NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_ciclos_usuaria FOREIGN KEY (usuaria_id) REFERENCES usuarias(id) ON DELETE CASCADE,
  KEY idx_ciclos_usuaria_fecha (usuaria_id, fecha_inicio)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fases (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ciclo_id INT UNSIGNED NOT NULL,
  nombre VARCHAR(50) NOT NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE NOT NULL,
  explicacion TEXT NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fases_ciclo FOREIGN KEY (ciclo_id) REFERENCES ciclos(id) ON DELETE CASCADE,
  KEY idx_fases_ciclo_fecha (ciclo_id, fecha_inicio),
  KEY idx_fases_nombre (nombre)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sintomas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuaria_id INT UNSIGNED NOT NULL,
  ciclo_id INT UNSIGNED NULL,
  fecha DATE NOT NULL,
  tipo_sintoma VARCHAR(80) NOT NULL,
  intensidad TINYINT UNSIGNED NULL,
  notas VARCHAR(255) NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sintomas_usuaria FOREIGN KEY (usuaria_id) REFERENCES usuarias(id) ON DELETE CASCADE,
  CONSTRAINT fk_sintomas_ciclo FOREIGN KEY (ciclo_id) REFERENCES ciclos(id) ON DELETE SET NULL,
  KEY idx_sintomas_usuaria_fecha (usuaria_id, fecha),
  KEY idx_sintomas_ciclo (ciclo_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS entradas_diario (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuaria_id INT UNSIGNED NOT NULL,
  fecha DATE NOT NULL,
  estado_animo VARCHAR(50) NOT NULL,
  emocion VARCHAR(80) NOT NULL,
  nota TEXT NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_diario_usuaria FOREIGN KEY (usuaria_id) REFERENCES usuarias(id) ON DELETE CASCADE,
  UNIQUE KEY uq_diario_usuaria_fecha (usuaria_id, fecha),
  KEY idx_diario_fecha (fecha)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS predicciones (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuaria_id INT UNSIGNED NOT NULL,
  ciclo_id INT UNSIGNED NULL,
  fecha_proximo_periodo DATE NOT NULL,
  fecha_ovulacion DATE NULL,
  ventana_fertil_inicio DATE NULL,
  ventana_fertil_fin DATE NULL,
  es_aproximada TINYINT(1) NOT NULL DEFAULT 1,
  metodo VARCHAR(80) NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_predicciones_usuaria FOREIGN KEY (usuaria_id) REFERENCES usuarias(id) ON DELETE CASCADE,
  CONSTRAINT fk_predicciones_ciclo FOREIGN KEY (ciclo_id) REFERENCES ciclos(id) ON DELETE SET NULL,
  KEY idx_predicciones_usuaria_fecha (usuaria_id, fecha_proximo_periodo)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS recomendaciones (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuaria_id INT UNSIGNED NULL,
  ciclo_id INT UNSIGNED NULL,
  fase_objetivo VARCHAR(50) NOT NULL,
  categoria VARCHAR(50) NOT NULL,
  contenido TEXT NOT NULL,
  fuente VARCHAR(255) NULL,
  creada_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_recomendaciones_usuaria FOREIGN KEY (usuaria_id) REFERENCES usuarias(id) ON DELETE CASCADE,
  CONSTRAINT fk_recomendaciones_ciclo FOREIGN KEY (ciclo_id) REFERENCES ciclos(id) ON DELETE SET NULL,
  KEY idx_recomendaciones_fase (fase_objetivo),
  KEY idx_recomendaciones_usuaria (usuaria_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notificaciones (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuaria_id INT UNSIGNED NOT NULL,
  tipo VARCHAR(50) NOT NULL,
  asunto VARCHAR(150) NOT NULL,
  cuerpo TEXT NOT NULL,
  canal VARCHAR(20) NOT NULL DEFAULT 'email_simulado',
  estado VARCHAR(20) NOT NULL DEFAULT 'simulado',
  programada_para DATETIME NULL,
  enviada_en DATETIME NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_notificaciones_usuaria FOREIGN KEY (usuaria_id) REFERENCES usuarias(id) ON DELETE CASCADE,
  KEY idx_notificaciones_usuaria_estado (usuaria_id, estado)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS formularios_iniciales (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuaria_id INT UNSIGNED NOT NULL,
  fecha_ultimo_periodo DATE NOT NULL,
  duracion_ciclo_dias TINYINT UNSIGNED NOT NULL,
  sintomas_periodo TEXT NULL,
  toma_medicamento TINYINT(1) NOT NULL DEFAULT 0,
  usa_anticonceptivo TINYINT(1) NOT NULL DEFAULT 0,
  padece_trastorno_hormonal TINYINT(1) NOT NULL DEFAULT 0,
  vida_sexual_activa TINYINT(1) NOT NULL DEFAULT 0,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_formulario_usuaria FOREIGN KEY (usuaria_id) REFERENCES usuarias(id) ON DELETE CASCADE,
  UNIQUE KEY uq_formulario_usuaria (usuaria_id)
) ENGINE=InnoDB;
