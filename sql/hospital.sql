-- ============================================================
-- S.I.G.S.M. - Ton Software Team - Base de datos del proyecto
--
-- Importar en phpMyAdmin: Importar > elegir este archivo.
--
-- Nota: en respuestas, valorRespuesta guarda el idOpcion elegido
-- (preguntas MultipleOpcion), 'SI'/'NO' (VerdaderoOFalso) o texto (Libre).
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

DROP DATABASE IF EXISTS hospital;
CREATE DATABASE IF NOT EXISTS hospital
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE hospital;

-- Usuario: datos comunes (pacientes y administrativos).
CREATE TABLE usuario (
  idUsuario       INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  cedulaIdentidad CHAR(8) DEFAULT NULL,
  estadoUsuario   ENUM('Activo','Bloqueado') NOT NULL DEFAULT 'Activo',
  fechaRegistro   DATETIME NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (idUsuario),
  UNIQUE KEY uq_usuario_ci (cedulaIdentidad)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE nombres (
  idNombre  INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre    VARCHAR(35) NOT NULL,
  idUsuario INT(10) UNSIGNED NOT NULL,
  PRIMARY KEY (idNombre),
  KEY idx_nombres_usuario (idUsuario),
  CONSTRAINT fk_nombres_usuario FOREIGN KEY (idUsuario)
    REFERENCES usuario (idUsuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE apellidos (
  idApellido INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  apellido   VARCHAR(35) NOT NULL,
  idUsuario  INT(10) UNSIGNED NOT NULL,
  PRIMARY KEY (idApellido),
  KEY idx_apellidos_usuario (idUsuario),
  CONSTRAINT fk_apellidos_usuario FOREIGN KEY (idUsuario)
    REFERENCES usuario (idUsuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Paciente: no inicia sesion (accede con la cedula del QR de la pulsera).
CREATE TABLE paciente (
  idPaciente       INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  fechaNacimiento  DATE DEFAULT NULL,
  idiomaPreferido  ENUM('Espanol','Ingles') NOT NULL DEFAULT 'Espanol',
  idUsuario        INT(10) UNSIGNED NOT NULL,
  PRIMARY KEY (idPaciente),
  UNIQUE KEY uq_paciente_usuario (idUsuario),
  CONSTRAINT fk_paciente_usuario FOREIGN KEY (idUsuario)
    REFERENCES usuario (idUsuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Administrativo: unico perfil con login.
CREATE TABLE administrativo (
  idAdministrativo  INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  cargo             VARCHAR(40) DEFAULT NULL,
  sector            VARCHAR(40) DEFAULT NULL,
  correoElectronico VARCHAR(254) NOT NULL,
  contrasenaHash    VARCHAR(255) NOT NULL,
  idUsuario         INT(10) UNSIGNED NOT NULL,
  PRIMARY KEY (idAdministrativo),
  UNIQUE KEY uq_admin_correo (correoElectronico),
  UNIQUE KEY uq_admin_usuario (idUsuario),
  CONSTRAINT fk_admin_usuario FOREIGN KEY (idUsuario)
    REFERENCES usuario (idUsuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Categoria y Especializacion: jerarquia de contenidos.
CREATE TABLE categoria (
  idCategoria      INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nombreCategoria  VARCHAR(60) NOT NULL,
  estadoCategoria  ENUM('Activa','Inactiva') NOT NULL DEFAULT 'Activa',
  PRIMARY KEY (idCategoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE especializacion (
  idEspecializacion      INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nombreEspecializacion  VARCHAR(60) NOT NULL,
  estadoEspecializacion  ENUM('Activa','Inactiva') NOT NULL DEFAULT 'Activa',
  idCategoria            INT(10) UNSIGNED NOT NULL,
  PRIMARY KEY (idEspecializacion),
  KEY idx_esp_categoria (idCategoria),
  CONSTRAINT fk_esp_categoria FOREIGN KEY (idCategoria)
    REFERENCES categoria (idCategoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- RecursoBase: documento o encuesta en un idioma. enlaceAcceso es la URL del QR.
CREATE TABLE recursobase (
  idRecursoBase    INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo           VARCHAR(150) NOT NULL,
  descripcion      VARCHAR(255) DEFAULT NULL,
  estadoRecurso    ENUM('Borrador','Publicado','Archivado') NOT NULL DEFAULT 'Borrador',
  fechaCreacion    DATETIME NOT NULL DEFAULT current_timestamp(),
  fechaPublicacion DATETIME DEFAULT NULL,
  enlaceAcceso     VARCHAR(255) NOT NULL,
  idioma           ENUM('Espanol','Ingles') NOT NULL DEFAULT 'Espanol',
  idEspecializacion INT(10) UNSIGNED NULL,
  PRIMARY KEY (idRecursoBase),
  UNIQUE KEY uq_recurso_enlace (enlaceAcceso),
  KEY idx_recurso_esp (idEspecializacion),
  CONSTRAINT fk_recurso_esp FOREIGN KEY (idEspecializacion)
    REFERENCES especializacion (idEspecializacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Gestiona: historial de acciones (idGestion permite repetir admin+recurso).
CREATE TABLE gestiona (
  idGestion          INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  idAdministrativo   INT(10) UNSIGNED NOT NULL,
  idRecursoBase      INT(10) UNSIGNED NOT NULL,
  tipoGestion        ENUM('Creacion','Modificacion','Publicacion','Archivado','Eliminacion') NOT NULL,
  observacionGestion VARCHAR(255) DEFAULT NULL,
  fechaGestion       DATETIME NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (idGestion),
  KEY idx_gestiona_admin (idAdministrativo),
  KEY idx_gestiona_recurso (idRecursoBase),
  CONSTRAINT fk_gestiona_admin FOREIGN KEY (idAdministrativo)
    REFERENCES administrativo (idAdministrativo),
  CONSTRAINT fk_gestiona_recurso FOREIGN KEY (idRecursoBase)
    REFERENCES recursobase (idRecursoBase)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- DocumentoInformativo y Encuesta: especializaciones de RecursoBase.
CREATE TABLE documentoinformativo (
  idDocumento              INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  formatoDocumento         VARCHAR(20) NOT NULL,
  versionDocumento         VARCHAR(20) NOT NULL DEFAULT '1.0',
  nombreDocumento          VARCHAR(150) NOT NULL,
  fechaUltimaModificacion  DATETIME NOT NULL DEFAULT current_timestamp()
                           ON UPDATE current_timestamp(),
  idRecursoBase            INT(10) UNSIGNED NOT NULL,
  PRIMARY KEY (idDocumento),
  UNIQUE KEY uq_doc_recurso (idRecursoBase),
  CONSTRAINT fk_doc_recurso FOREIGN KEY (idRecursoBase)
    REFERENCES recursobase (idRecursoBase)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE encuesta (
  idEncuesta    INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  fechaInicio   DATETIME DEFAULT NULL,
  fechaFin      DATETIME DEFAULT NULL,
  esAnonima     TINYINT(1) NOT NULL DEFAULT 1,
  idRecursoBase INT(10) UNSIGNED NOT NULL,
  idCategoria INT(10) UNSIGNED NULL,
  PRIMARY KEY (idEncuesta),
  UNIQUE KEY uq_encuesta_recurso (idRecursoBase),
  KEY idx_encuesta_categoria (idCategoria),
  CONSTRAINT fk_encuesta_recurso FOREIGN KEY (idRecursoBase)
    REFERENCES recursobase (idRecursoBase),
  CONSTRAINT fk_encuesta_categoria FOREIGN KEY (idCategoria)
    REFERENCES categoria (idCategoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE participacion (
  idPaciente INT UNSIGNED NOT NULL,
  idEncuesta INT UNSIGNED NOT NULL,
  UNIQUE KEY uq_participacion_paciente_encuesta (idPaciente, idEncuesta),
  KEY idx_participacion_encuesta (idEncuesta),
  CONSTRAINT fk_participacion_paciente FOREIGN KEY (idPaciente)
    REFERENCES paciente (idPaciente),
  CONSTRAINT fk_participacion_encuesta FOREIGN KEY (idEncuesta)
    REFERENCES encuesta (idEncuesta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE envioanonimo (
  idEnvio CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  idEncuesta INT UNSIGNED NOT NULL,
  PRIMARY KEY (idEnvio),
  KEY idx_envio_encuesta (idEncuesta),
  CONSTRAINT fk_envio_encuesta FOREIGN KEY (idEncuesta)
    REFERENCES encuesta (idEncuesta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE pregunta (
  idPregunta     INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  textoPregunta  VARCHAR(255) NOT NULL,
  tipoRespuesta  ENUM('Binaria','Multiple','Unica','Estrellas','Libre') NOT NULL,
  ordenPregunta  INT(10) UNSIGNED NOT NULL,
  obligatoria    TINYINT(1) NOT NULL DEFAULT 1,
  idEncuesta     INT(10) UNSIGNED NOT NULL,
  PRIMARY KEY (idPregunta),
  KEY idx_pregunta_encuesta (idEncuesta),
  CONSTRAINT fk_pregunta_encuesta FOREIGN KEY (idEncuesta)
    REFERENCES encuesta (idEncuesta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE opcion (
  idOpcion    INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  textoOpcion VARCHAR(100) NOT NULL,
  ordenOpcion INT(10) UNSIGNED NOT NULL,
  idPregunta  INT(10) UNSIGNED NOT NULL,
  PRIMARY KEY (idOpcion),
  KEY idx_opcion_pregunta (idPregunta),
  CONSTRAINT fk_opcion_pregunta FOREIGN KEY (idPregunta)
    REFERENCES pregunta (idPregunta) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Respuesta: anonima, no se vincula al paciente.
CREATE TABLE respuesta (
  idRespuesta    INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  valorRespuesta TEXT NULL,
  fechaRespuesta DATETIME NULL DEFAULT NULL,
  idPregunta     INT(10) UNSIGNED NOT NULL,
  idEnvio CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NULL,
  PRIMARY KEY (idRespuesta),
  KEY idx_respuesta_pregunta (idPregunta),
  KEY idx_respuesta_envio (idEnvio),
  CONSTRAINT fk_respuesta_pregunta FOREIGN KEY (idPregunta)
    REFERENCES pregunta (idPregunta),
  CONSTRAINT fk_respuesta_envio FOREIGN KEY (idEnvio)
    REFERENCES envioanonimo (idEnvio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- DATOS DE PRUEBA
-- ============================================================

-- Usuarios (1-3 administrativos, 4-8 pacientes)
INSERT INTO usuario (idUsuario, cedulaIdentidad, estadoUsuario, fechaRegistro) VALUES
(1, '35001111', 'Activo',     '2026-01-10 09:00:00'),
(2, '38222222', 'Activo',     '2026-01-12 10:30:00'),
(3, '40333333', 'Activo',     '2026-01-15 14:00:00'),
(4, '4033221',  'Activo',     '2026-02-01 08:15:00'),
(5, '5044332',  'Activo',     '2026-02-03 11:40:00'),
(6, '6055443',  'Activo',     '2026-02-10 16:20:00'),
(7, '7066554',  'Activo',     '2026-03-05 09:50:00'),
(8, '8077665',  'Bloqueado',  '2026-03-08 12:10:00');

-- Nombres (multivaluado: Ana y Diego tienen dos)
INSERT INTO nombres (idNombre, nombre, idUsuario) VALUES
(1, 'Ana', 1), (2, 'Ana Soledad', 1),
(3, 'Luis', 2),
(4, 'María', 3),
(5, 'Jorge', 4),
(6, 'Lucía', 5),
(7, 'Pedro', 6),
(8, 'Valentina', 7),
(9, 'Diego', 8), (10, 'Diego Martín', 8);

-- Apellidos (multivaluado: Ana tiene dos)
INSERT INTO apellidos (idApellido, apellido, idUsuario) VALUES
(1, 'Pérez', 1), (2, 'Fernández', 1),
(3, 'Gómez', 2),
(4, 'Rodríguez', 3),
(5, 'Díaz', 4),
(6, 'Romero', 5),
(7, 'Sosa', 6),
(8, 'Acosta', 7),
(9, 'Méndez', 8);

-- Pacientes
INSERT INTO paciente (idPaciente, fechaNacimiento, idiomaPreferido, idUsuario) VALUES
(1, '1991-01-01', 'Espanol', 4),
(2, '1992-02-02', 'Espanol', 5),
(3, '1978-06-15', 'Espanol', 6),
(4, '2001-09-30', 'Ingles',  7),
(5, '1965-12-20', 'Espanol', 8);

-- Administrativos
-- Claves de prueba: Admin2026* / Secretaria2026* / Jefe2026*
INSERT INTO administrativo (idAdministrativo, cargo, sector, correoElectronico, contrasenaHash, idUsuario) VALUES
(1, 'Administrador', 'Admisión',      'admin@hc.edu.uy',
 '$2y$10$5cF4geGjKRWNYwLi1qFyIOTFrMD3RLusF9ASYf3lc.al5ZQNu0QmG', 1),
(2, 'Secretaria',    'Documentación', 'secretaria@hc.edu.uy',
 '$2y$10$qsZldSYPKHtAuUWEMYF1yeum217oW8ujOL2rWmuhWZaIRn84Dcu/m', 2),
(3, 'Jefe de Sector','Documentación', 'jefe@hc.edu.uy',
 '$2y$10$M5k729WuMyWVeoJRN1H5d.6.sgfX8Jjn8iCnr0N.S/cCzkVZK4ZuG', 3);

-- Categorías
INSERT INTO categoria (idCategoria, nombreCategoria, estadoCategoria) VALUES
(1, 'Estudios Médicos',        'Activa'),
(2, 'Prevención y Cuidados',   'Activa'),
(3, 'Enfermería',              'Activa'),
(4, 'Programas del Hospital',  'Activa');

-- Especializaciones
INSERT INTO especializacion (idEspecializacion, nombreEspecializacion, estadoEspecializacion, idCategoria) VALUES
(1, 'Imagenología',             'Activa', 1),
(2, 'Cardiología',              'Activa', 1),
(3, 'Nefrología y Trasplante',  'Activa', 1),
(4, 'Prevención de Infecciones','Activa', 2),
(5, 'Plan de Alta',             'Activa', 3),
(6, 'Atención General',         'Activa', 4);

-- Recursos (pares por idioma: 1-2 imagenología, 3-4 cardiología, 6-7 infecciones)
INSERT INTO recursobase (idRecursoBase, titulo, descripcion, estadoRecurso, fechaCreacion, fechaPublicacion, enlaceAcceso, idioma, idEspecializacion) VALUES
(1, 'Preparación para estudios imagenológicos',
    'Indicaciones previas para tomografía y resonancia magnética.',
    'Publicado', '2026-04-01 09:00:00', '2026-04-02 10:00:00',
    '/sigsm/public/ver_documento.php?id=1', 'Espanol', 1),
(2, 'Preparation for imaging studies',
    'Preparation instructions for CT and MRI scans.',
    'Publicado', '2026-04-01 09:05:00', '2026-04-02 10:00:00',
    '/sigsm/public/ver_documento.php?id=2', 'Ingles', 1),
(3, 'Indicaciones ecocardiograma con dobutamina',
    'Cómo concurrir al estudio y cuidados posteriores.',
    'Publicado', '2026-04-05 11:00:00', '2026-04-06 09:30:00',
    '/sigsm/public/ver_documento.php?id=3', 'Espanol', 2),
(4, 'Dobutamine stress echocardiogram instructions',
    'How to attend the study and aftercare.',
    'Borrador', '2026-04-05 11:10:00', NULL,
    '/sigsm/public/ver_documento.php?id=4', 'Ingles', 2),
(5, 'Plan de alta - Nefrología',
    'Indicaciones de enfermería al alta del paciente.',
    'Publicado', '2026-04-10 08:00:00', '2026-04-11 08:30:00',
    '/sigsm/public/ver_documento.php?id=5', 'Espanol', 5),
(6, 'Prevención de infecciones',
    'Recomendaciones para pacientes y familiares.',
    'Publicado', '2026-04-12 10:00:00', '2026-04-13 09:00:00',
    '/sigsm/public/ver_documento.php?id=6', 'Espanol', 4),
(7, 'Infection prevention',
    'Recommendations for patients and relatives.',
    'Borrador', '2026-04-12 10:05:00', NULL,
    '/sigsm/public/ver_documento.php?id=7', 'Ingles', 4),
(8, 'Encuesta estándar de satisfacción',
    'Encuesta anónima de satisfacción con la atención.',
    'Publicado', '2026-05-01 09:00:00', '2026-05-02 09:00:00',
    '/sigsm/public/encuesta.php?id=1', 'Espanol', 6),
(9, 'Standard satisfaction survey',
    'Anonymous satisfaction survey about your care.',
    'Publicado', '2026-05-01 09:05:00', '2026-05-02 09:00:00',
    '/sigsm/public/encuesta.php?id=2', 'Ingles', 6);

-- Documentos informativos (recursos 1-7)
INSERT INTO documentoinformativo (idDocumento, formatoDocumento, versionDocumento, nombreDocumento, idRecursoBase) VALUES
(1, 'PDF', '1.1', 'preparacion_imagenologia_es.pdf', 1),
(2, 'PDF', '1.1', 'preparacion_imagenologia_en.pdf', 2),
(3, 'PDF', '1.0', 'ecocardiograma_dobutamina_es.pdf', 3),
(4, 'PDF', '1.0', 'ecocardiograma_dobutamina_en.pdf', 4),
(5, 'PDF', '2.0', 'plan_alta_nefrologia_es.pdf', 5),
(6, 'PDF', '1.2', 'prevencion_infecciones_es.pdf', 6),
(7, 'PDF', '1.2', 'prevencion_infecciones_en.pdf', 7);

-- Encuestas (recursos 8-9)
INSERT INTO encuesta (idEncuesta, fechaInicio, fechaFin, esAnonima, idRecursoBase, idCategoria) VALUES
(1, '2026-05-02 00:00:00', '2026-12-31 23:59:59', 1, 8, 4),
(2, '2026-05-02 00:00:00', '2026-12-31 23:59:59', 1, 9, 4);

-- Preguntas (encuesta 1 en español, encuesta 2 en inglés)
INSERT INTO pregunta (idPregunta, textoPregunta, tipoRespuesta, ordenPregunta, obligatoria, idEncuesta) VALUES
(1, '¿Cómo evalúa la atención recibida?',          'Unica',  1, 1, 1),
(2, '¿Recomendaría el hospital a un familiar?',    'Binaria', 2, 1, 1),
(3, 'Comentarios o sugerencias',                   'Libre',           3, 0, 1),
(4, '¿Cómo evalúa la limpieza del centro?',        'Unica',  4, 1, 1),
(5, 'How would you rate the care received?',       'Unica',  1, 1, 2),
(6, 'Would you recommend the hospital to a relative?', 'Binaria', 2, 1, 2),
(7, 'Comments or suggestions',                     'Libre',           3, 0, 2);

-- Opciones (p1: 1-5, p4: 6-9, p5: 10-14)
INSERT INTO opcion (idOpcion, textoOpcion, ordenOpcion, idPregunta) VALUES
(1,  'Excelente', 1, 1),
(2,  'Muy bueno', 2, 1),
(3,  'Bueno',     3, 1),
(4,  'Regular',   4, 1),
(5,  'Malo',      5, 1),
(6,  'Excelente', 1, 4),
(7,  'Bueno',     2, 4),
(8,  'Regular',   3, 4),
(9,  'Malo',      4, 4),
(10, 'Excellent', 1, 5),
(11, 'Very good', 2, 5),
(12, 'Good',      3, 5),
(13, 'Fair',      4, 5),
(14, 'Poor',      5, 5);

-- Respuestas anonimas de ejemplo
INSERT INTO respuesta (idRespuesta, valorRespuesta, fechaRespuesta, idPregunta) VALUES
(1, '1', '2026-06-01 10:15:00', 1),
(2, 'SI', '2026-06-01 10:15:00', 2),
(3, 'Muy buena atención, gracias.', '2026-06-01 10:15:00', 3),
(4, '7', '2026-06-01 10:15:00', 4),
(5, '2', '2026-06-03 15:40:00', 1),
(6, 'SI', '2026-06-03 15:40:00', 2),
(7, '12', '2026-06-05 09:20:00', 5),
(8, 'NO', '2026-06-05 09:20:00', 6),
(9, 'Everything was great.', '2026-06-05 09:20:00', 7);

-- Historial de gestiones (fila 1-3: mismo admin y recurso, para probar el historial)
INSERT INTO gestiona (idGestion, idAdministrativo, idRecursoBase, tipoGestion, observacionGestion, fechaGestion) VALUES
(1, 1, 1, 'Creacion',     'Alta del documento de imagenologia.',        '2026-04-01 09:00:00'),
(2, 1, 1, 'Modificacion','Actualizacion de la version a 1.1.',          '2026-04-02 09:30:00'),
(3, 1, 1, 'Publicacion',  'Publicado en el portal del paciente.',       '2026-04-02 10:00:00'),
(4, 2, 2, 'Creacion',     'Version en ingles creada.',                  '2026-04-01 09:05:00'),
(5, 3, 3, 'Creacion',     'Alta del documento de cardiologia.',         '2026-04-05 11:00:00'),
(6, 2, 9, 'Publicacion',  'Encuesta en ingles publicada.',              '2026-05-02 09:00:00'),
(7, 3, 4, 'Archivado',    'Revisión pendiente de traducción médica.',   '2026-06-15 16:00:00');

COMMIT;
