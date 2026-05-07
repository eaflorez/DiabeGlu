-- Script SQL para el proyecto Diabet Gluc
-- Base de datos: diabet_gluc
-- Motor: MySQL / MariaDB

CREATE DATABASE IF NOT EXISTS `diabet_gluc`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `diabet_gluc`;

-- Tabla de médicos para mantener integridad médica
CREATE TABLE IF NOT EXISTS `Medico` (
  `id_medico` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(150) NOT NULL,
  `especialidad` VARCHAR(120) NOT NULL,
  `correo` VARCHAR(255) NOT NULL UNIQUE,
  `telefono` VARCHAR(30) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabla de usuarios/pacientes
CREATE TABLE IF NOT EXISTS `Usuario` (
  `id_usuario` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(150) NOT NULL,
  `correo` VARCHAR(255) NOT NULL UNIQUE,
  `contraseña` VARCHAR(255) NOT NULL,
  `fecha_nacimiento` DATE NOT NULL,
  `id_medico` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_usuario_medico`
    FOREIGN KEY (`id_medico`)
    REFERENCES `Medico`(`id_medico`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Tabla de dietas asociadas a pacientes
CREATE TABLE IF NOT EXISTS `Dieta` (
  `id_dieta` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `id_usuario` INT UNSIGNED NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `fecha_inicio` DATE NOT NULL,
  `objetivo` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_dieta_usuario`
    FOREIGN KEY (`id_usuario`)
    REFERENCES `Usuario`(`id_usuario`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Tabla de registro de insulina por paciente
CREATE TABLE IF NOT EXISTS `Registro_Insulina` (
  `id_insulina` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `id_usuario` INT UNSIGNED NOT NULL,
  `tipo_insulina` VARCHAR(120) NOT NULL,
  `dosis` DECIMAL(6,2) NOT NULL,
  `fecha_hora` DATETIME NOT NULL,
  `notas` VARCHAR(500) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_insulina_usuario`
    FOREIGN KEY (`id_usuario`)
    REFERENCES `Usuario`(`id_usuario`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Tabla de registro de glucosa por paciente
CREATE TABLE IF NOT EXISTS `Registro_Glucosa` (
  `id_registro` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `id_usuario` INT UNSIGNED NOT NULL,
  `nivel_glucosa` DECIMAL(5,2) NOT NULL,
  `fecha_hora` DATETIME NOT NULL,
  `notas` VARCHAR(500) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_glucosa_usuario`
    FOREIGN KEY (`id_usuario`)
    REFERENCES `Usuario`(`id_usuario`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Insertar datos de ejemplo opcionales
INSERT INTO `Medico` (`nombre`, `especialidad`, `correo`, `telefono`)
VALUES ('Dra. Ana López', 'Endocrinología', 'ana.lopez@clinica.com', '+34 600 123 456');

INSERT INTO `Usuario` (`nombre`, `correo`, `contraseña`, `fecha_nacimiento`, `id_medico`)
VALUES ('María Pérez', 'maria.perez@ejemplo.com', '$2y$10$NyXS6WNR7ZSc8wTS.wvof.dZIvFcQpiHbWmZibLmVUmU5D77RhB.C', '1984-05-12', 1);

INSERT INTO `Dieta` (`id_usuario`, `descripcion`, `fecha_inicio`, `objetivo`)
VALUES (1, 'Plan alimenticio bajo en carbohidratos con énfasis en verduras y proteínas magras.', '2026-05-01', 'Mantener niveles de glucosa estables y mejorar control postprandial.');

INSERT INTO `Registro_Insulina` (`id_usuario`, `tipo_insulina`, `dosis`, `fecha_hora`, `notas`)
VALUES
  (1, 'Insulina rápida', 6.00, '2026-05-04 08:15:00', 'Antes del desayuno'),
  (1, 'Insulina basal', 18.00, '2026-05-03 22:00:00', 'Noche'),
  (1, 'Insulina rápida', 5.50, '2026-05-03 13:00:00', 'Antes del almuerzo');

INSERT INTO `Registro_Glucosa` (`id_usuario`, `nivel_glucosa`, `fecha_hora`, `notas`)
VALUES
  (1, 112.50, '2026-05-04 08:30:00', 'Antes del desayuno'),
  (1, 145.20, '2026-05-04 10:00:00', '2 horas después de desayuno'),
  (1, 98.75, '2026-05-03 20:15:00', 'Antes de la cena'),
  (1, 135.00, '2026-05-03 22:30:00', 'Después de la cena');
