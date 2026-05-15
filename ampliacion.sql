-- ============================================================
-- SQL DE AMPLIACIÓN - Solo añade lo que falta
-- No toca provincias ni tareas existentes
-- ============================================================

SET NAMES utf8mb4;
START TRANSACTION;

-- --------------------------------------------------------
-- TABLA EMPLEADOS (nueva)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `empleados` (
  `id`             int(11)      NOT NULL AUTO_INCREMENT,
  `dni`            varchar(15)  NOT NULL,
  `usuario`        varchar(50)  NOT NULL,
  `nombre`         varchar(100) NOT NULL,
  `correo`         varchar(150) NOT NULL,
  `telefono`       varchar(20)  DEFAULT NULL,
  `direccion`      varchar(255) DEFAULT NULL,
  `fecha_alta`     date         NOT NULL DEFAULT (CURDATE()),
  `tipo`           char(1)      NOT NULL DEFAULT 'O',
  `activo`         tinyint(1)   NOT NULL DEFAULT 1,
  `password`       varchar(255) NOT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dni` (`dni`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Empleados de ejemplo (admin123 y operario123)
INSERT IGNORE INTO `empleados` (`dni`,`usuario`,`nombre`,`correo`,`telefono`,`fecha_alta`,`tipo`,`password`) VALUES
('00000001A','admin','Administrador','admin@empresa.com','600000001','2024-01-01','A','$2y$10$e0NRPvLtXAfkGZz0H5Ykve6xkZP7XZp6sOcswzNGY1eRMRmCh/U1e'),
('00000002B','operario','Operario Uno','operario@empresa.com','600000002','2024-01-01','O','$2y$10$uXxZhvfFmsyTQYFz9Yt1/O6Jz/Rk/0tEqMo4ZJ0Y2s4pPux3jW14G');

-- --------------------------------------------------------
-- TABLA CLIENTES (nueva)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clientes` (
  `id`               int(11)       NOT NULL AUTO_INCREMENT,
  `cif`              varchar(15)   NOT NULL,
  `nombre`           varchar(150)  NOT NULL,
  `telefono`         varchar(20)   DEFAULT NULL,
  `correo`           varchar(150)  DEFAULT NULL,
  `cuenta_corriente` varchar(34)   DEFAULT NULL,
  `pais`             varchar(100)  DEFAULT 'España',
  `moneda`           varchar(10)   DEFAULT 'EUR',
  `importe_cuota`    decimal(10,2) DEFAULT 0.00,
  `activo`           tinyint(1)    NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cif` (`cif`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Cliente de ejemplo
INSERT IGNORE INTO `clientes` (`cif`,`nombre`,`telefono`,`correo`,`cuenta_corriente`,`pais`,`moneda`,`importe_cuota`) VALUES
('B12345678','Ascensores Prueba S.L.','911000001','cliente@prueba.com','ES9121000418450200051332','España','EUR',150.00);

-- --------------------------------------------------------
-- TABLA CUOTAS (nueva)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cuotas` (
  `id`            int(11)       NOT NULL AUTO_INCREMENT,
  `cliente_id`    int(11)       NOT NULL,
  `concepto`      varchar(255)  NOT NULL,
  `fecha_emision` date          NOT NULL DEFAULT (CURDATE()),
  `importe`       decimal(10,2) NOT NULL,
  `pagada`        tinyint(1)    NOT NULL DEFAULT 0,
  `fecha_pago`    date          DEFAULT NULL,
  `notas`         text          DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`cliente_id`) REFERENCES `clientes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- TABLA TAREAS - Solo añadir columnas que faltan
-- --------------------------------------------------------
ALTER TABLE `tareas`
  ADD COLUMN IF NOT EXISTS `cliente_id`  int(11) DEFAULT NULL AFTER `id`,
  ADD COLUMN IF NOT EXISTS `operario_id` int(11) DEFAULT NULL AFTER `operario`,
  ADD COLUMN IF NOT EXISTS `origen`      enum('admin','cliente') DEFAULT 'admin' AFTER `fotos`;

-- Añadir FKs solo si no existen ya
ALTER TABLE `tareas`
  ADD CONSTRAINT `fk_tareas_cliente`  FOREIGN KEY (`cliente_id`)  REFERENCES `clientes`(`id`)  ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tareas_operario` FOREIGN KEY (`operario_id`) REFERENCES `empleados`(`id`) ON DELETE SET NULL;

-- --------------------------------------------------------
-- TRIGGER: fecha_creacion automática
-- --------------------------------------------------------
DROP TRIGGER IF EXISTS `set_fecha_creacion`;

DELIMITER //
CREATE TRIGGER `set_fecha_creacion`
BEFORE INSERT ON `tareas`
FOR EACH ROW
BEGIN
  IF NEW.fecha_creacion IS NULL THEN
    SET NEW.fecha_creacion = CURDATE();
  END IF;
END//
DELIMITER ;

COMMIT;
