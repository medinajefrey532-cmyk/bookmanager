-- ========================================================
-- Base de Datos: dblibreria
-- Proyecto Final: Sistema de Gestión de Librería "BookManager"
-- ========================================================

CREATE DATABASE IF NOT EXISTS `dblibreria` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `dblibreria`;

-- --------------------------------------------------------
-- Estructura de tabla para `publicadores` (Editoriales)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `titulos`;
DROP TABLE IF EXISTS `tiendas`;
DROP TABLE IF EXISTS `publicadores`;

CREATE TABLE `publicadores` (
  `id_pub` VARCHAR(10) NOT NULL,
  `nombre_pub` VARCHAR(100) NOT NULL,
  `ciudad` VARCHAR(50) DEFAULT NULL,
  `estado` VARCHAR(50) DEFAULT NULL,
  `pais` VARCHAR(50) DEFAULT 'República Dominicana',
  PRIMARY KEY (`id_pub`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `publicadores`
INSERT INTO `publicadores` (`id_pub`, `nombre_pub`, `ciudad`, `estado`, `pais`) VALUES
('PUB01', 'Editorial Santillana', 'Santo Domingo', 'Distrito Nacional', 'República Dominicana'),
('PUB02', 'Planeta Libros', 'Santiago', 'Santiago', 'República Dominicana'),
('PUB03', 'Penguin Random House', 'Santo Domingo', 'Distrito Nacional', 'República Dominicana'),
('PUB04', 'Editorial Panamericana', 'Bogotá', 'Cundinamarca', 'Colombia'),
('PUB05', 'Fondo de Cultura Económica', 'Ciudad de México', 'CDMX', 'México');

-- --------------------------------------------------------
-- Estructura de tabla para `tiendas` (Red de Distribución)
-- --------------------------------------------------------
CREATE TABLE `tiendas` (
  `id_tienda` VARCHAR(10) NOT NULL,
  `nombre_tienda` VARCHAR(100) NOT NULL,
  `direccion` VARCHAR(150) DEFAULT NULL,
  `ciudad` VARCHAR(50) DEFAULT NULL,
  `estado` VARCHAR(50) DEFAULT NULL,
  `codigo_postal` VARCHAR(15) DEFAULT NULL,
  PRIMARY KEY (`id_tienda`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `tiendas`
INSERT INTO `tiendas` (`id_tienda`, `nombre_tienda`, `direccion`, `ciudad`, `estado`, `codigo_postal`) VALUES
('TND01', 'Librería Cuesta Santo Domingo', 'Av. 27 de Febrero esq. Abraham Lincoln', 'Santo Domingo', 'Distrito Nacional', '10101'),
('TND02', 'Librería Dominicana Santiago', 'Calle del Sol #45', 'Santiago', 'Santiago', '51000'),
('TND03', 'Librería Universitaria UASD', 'Av. Alma Máter', 'Santo Domingo', 'Distrito Nacional', '10105'),
('TND04', 'Librería La Sirena Este', 'Carretera Mella km 8', 'Santo Domingo Este', 'Santo Domingo', '11501'),
('TND05', 'Librería Colonial', 'Calle El Conde #102', 'Santo Domingo', 'Distrito Nacional', '10210');

-- --------------------------------------------------------
-- Estructura de tabla para `titulos` (Libros)
-- --------------------------------------------------------
CREATE TABLE `titulos` (
  `id_titulo` VARCHAR(10) NOT NULL,
  `titulo` VARCHAR(150) NOT NULL,
  `tipo` VARCHAR(50) NOT NULL,
  `id_pub` VARCHAR(10) NOT NULL,
  `precio` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `avance` DECIMAL(10,2) DEFAULT 0.00,
  `regalias` INT DEFAULT 0,
  `ventas_anuales` INT DEFAULT 0,
  `fecha_pub` DATE DEFAULT NULL,
  `notas` TEXT DEFAULT NULL,
  PRIMARY KEY (`id_titulo`),
  KEY `fk_titulos_publicadores` (`id_pub`),
  CONSTRAINT `fk_titulos_publicadores` FOREIGN KEY (`id_pub`) REFERENCES `publicadores` (`id_pub`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `titulos`
INSERT INTO `titulos` (`id_titulo`, `titulo`, `tipo`, `id_pub`, `precio`, `avance`, `regalias`, `ventas_anuales`, `fecha_pub`, `notas`) VALUES
('LIB001', 'Cien Años de Soledad', 'Novela', 'PUB02', 850.00, 5000.00, 15, 1240, '1967-05-30', 'Obra cumbre del realismo mágico por Gabriel García Márquez.'),
('LIB002', 'La Mañosa', 'Novela', 'PUB01', 550.00, 1500.00, 10, 890, '1936-08-15', 'Novela dominicana clásica de Juan Bosch sobre las revoluciones.'),
('LIB003', 'Programación Orientada a Objetos en PHP 8', 'Tecnología', 'PUB03', 1200.00, 3000.00, 18, 450, '2023-03-10', 'Guía completa sobre diseño de software y POO moderna.'),
('LIB004', 'Bases de Datos Relacionales y SQL Avanzado', 'Tecnología', 'PUB04', 1100.00, 2500.00, 12, 620, '2022-11-20', 'Teoría y práctica de MySQL, normalización y optimización.'),
('LIB005', 'El Principito', 'Fábula', 'PUB05', 450.00, 1000.00, 10, 2100, '1943-04-06', 'Clásico de Antoine de Saint-Exupéry sobre la vida y el amor.'),
('LIB006', 'Over', 'Novela', 'PUB01', 480.00, 1200.00, 10, 340, '1939-01-01', 'Relato realista sobre la industria azucarera por Ramón Marrero Aristy.');
