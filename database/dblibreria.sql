-- ========================================================
-- Base de Datos: dblibreria
-- Proyecto Final: Sistema de Gestión de Librería "BookManager"
-- ========================================================

CREATE DATABASE IF NOT EXISTS `dblibreria` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `dblibreria`;

-- --------------------------------------------------------
-- Estructura de tabla para `ventas`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `ventas`;
DROP TABLE IF EXISTS `titulos`;
DROP TABLE IF EXISTS `tiendas`;
DROP TABLE IF EXISTS `publicadores`;

-- --------------------------------------------------------
-- Estructura de tabla para `publicadores` (Editoriales)
-- --------------------------------------------------------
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
('TND03', 'Librería Universitaria UASD', 'Av. Alma Máter, Ciudad Universitaria', 'Santo Domingo', 'Distrito Nacional', '10105'),
('TND04', 'Librería Cuesta Bella Vista Mall', 'Av. Sarasota #48', 'Santo Domingo', 'Distrito Nacional', '10112'),
('TND05', 'Librería Colonial El Conde', 'Calle El Conde #102, Ciudad Colonial', 'Santo Domingo', 'Distrito Nacional', '10210');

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
('LIB001', 'Cien Años de Soledad', 'Novela', 'PUB02', 850.00, 5000.00, 15, 50, '1967-05-30', 'Obra cumbre del realismo mágico por Gabriel García Márquez.'),
('LIB002', 'La Mañosa', 'Novela', 'PUB01', 550.00, 1500.00, 10, 50, '1936-08-15', 'Novela dominicana clásica de Juan Bosch sobre las revoluciones.'),
('LIB003', 'El Principito', 'Fábula', 'PUB05', 450.00, 1000.00, 10, 60, '1943-04-06', 'Clásico universal de Antoine de Saint-Exupéry sobre la vida y el amor.'),
('LIB004', 'Don Quijote de la Mancha', 'Novela Clásica', 'PUB03', 950.00, 3000.00, 12, 38, '1605-01-16', 'Obra fundamental de la literatura universal por Miguel de Cervantes.'),
('LIB005', 'Over', 'Novela', 'PUB01', 480.00, 1200.00, 10, 27, '1939-01-01', 'Novela social dominicana de Ramón Marrero Aristy.'),
('LIB006', 'Hay un País en el Mundo', 'Poesía', 'PUB01', 380.00, 800.00, 10, 90, '1949-05-01', 'Poema cumbre de la literatura dominicana por Pedro Mir.'),
('LIB007', 'Enriquillo', 'Novela Histórica', 'PUB02', 620.00, 1800.00, 10, 40, '1882-01-01', 'Gran novela indigenista dominicana de Manuel de Jesús Galván.'),
('LIB008', 'La Fiesta del Chivo', 'Novela Histórica', 'PUB03', 890.00, 4000.00, 14, 58, '2000-03-01', 'Novela histórica de Mario Vargas Llosa ambientada en Santo Domingo.');

-- --------------------------------------------------------
-- Estructura de tabla para `ventas` (Historial de Transacciones)
-- --------------------------------------------------------
CREATE TABLE `ventas` (
  `id_venta` INT AUTO_INCREMENT PRIMARY KEY,
  `id_tienda` VARCHAR(10) NOT NULL,
  `id_titulo` VARCHAR(10) NOT NULL,
  `cantidad` INT NOT NULL DEFAULT 1,
  `precio_unitario` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `fecha_venta` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `notas` VARCHAR(255) DEFAULT NULL,
  INDEX (`id_tienda`),
  INDEX (`id_titulo`),
  CONSTRAINT `fk_ventas_tiendas` FOREIGN KEY (`id_tienda`) REFERENCES `tiendas` (`id_tienda`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_ventas_titulos` FOREIGN KEY (`id_titulo`) REFERENCES `titulos` (`id_titulo`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `ventas`
INSERT INTO `ventas` (`id_tienda`, `id_titulo`, `cantidad`, `precio_unitario`, `total`, `fecha_venta`, `notas`) VALUES
('TND01', 'LIB001', 25, 850.00, 21250.00, '2026-11-12 10:00:00', 'Factura FC-1049 - Venta en mostrador'),
('TND02', 'LIB001', 15, 850.00, 12750.00, '2026-11-14 11:30:00', 'Factura FC-1052 - Adquisición para biblioteca'),
('TND05', 'LIB001', 10, 850.00, 8500.00,  '2026-11-15 17:00:00', 'Factura FC-1055 - Venta turistas Zona Colonial'),
('TND02', 'LIB002', 30, 550.00, 16500.00, '2026-11-15 15:45:00', 'Factura FC-1058 - Venta colegios del Cibao'),
('TND03', 'LIB002', 20, 550.00, 11000.00, '2026-11-16 10:30:00', 'Factura FC-1061 - Estudiantes de Letras UASD'),
('TND01', 'LIB003', 35, 450.00, 15750.00, '2026-11-16 12:10:00', 'Factura FC-1064 - Lectura juvenil recomendada'),
('TND04', 'LIB003', 25, 450.00, 11250.00, '2026-11-17 14:20:00', 'Factura FC-1067 - Venta familiar sucursal Este'),
('TND02', 'LIB004', 12, 950.00, 11400.00, '2026-11-17 16:00:00', 'Factura FC-1070 - Edición conmemorativa Cervantes'),
('TND03', 'LIB004', 18, 950.00, 17100.00, '2026-11-18 11:15:00', 'Factura FC-1073 - Cátedra de Literatura Española'),
('TND05', 'LIB004', 8,  950.00, 7600.00,  '2026-11-18 18:00:00', 'Factura FC-1076 - Coleccionistas Zona Colonial'),
('TND03', 'LIB005', 15, 480.00, 7200.00,  '2026-11-19 14:00:00', 'Factura FC-1079 - Adquisición histórica UASD'),
('TND04', 'LIB005', 12, 480.00, 5760.00,  '2026-11-19 18:30:00', 'Factura FC-1082 - Novela histórica San Isidro'),
('TND01', 'LIB006', 40, 380.00, 15200.00, '2026-11-20 10:00:00', 'Factura FC-1085 - Recital de poesía nacional'),
('TND03', 'LIB006', 30, 380.00, 11400.00, '2026-11-20 15:20:00', 'Factura FC-1088 - Homenaje a Pedro Mir en UASD'),
('TND05', 'LIB006', 20, 380.00, 7600.00,  '2026-11-21 16:45:00', 'Factura FC-1091 - Edición de bolsillo El Conde'),
('TND02', 'LIB007', 22, 620.00, 13640.00, '2026-11-21 12:30:00', 'Factura FC-1094 - Lecturas clásicas Santiago'),
('TND04', 'LIB007', 18, 620.00, 11160.00, '2026-11-22 17:15:00', 'Factura FC-1097 - Club de lectura zona este'),
('TND01', 'LIB008', 28, 890.00, 24920.00, '2026-11-22 11:00:00', 'Factura FC-1100 - Bestseller de temporada'),
('TND04', 'LIB008', 16, 890.00, 14240.00, '2026-11-23 13:40:00', 'Factura FC-1103 - Sucursal Bella Vista Mall'),
('TND05', 'LIB008', 14, 890.00, 12460.00, '2026-11-23 19:00:00', 'Factura FC-1106 - Ruta histórica Ciudad Colonial');
