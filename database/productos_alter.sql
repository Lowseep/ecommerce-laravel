ALTER TABLE productos
  ADD COLUMN categoria_id BIGINT NOT NULL AFTER users_id,
  ADD COLUMN nombre VARCHAR(255) NOT NULL AFTER categoria_id,
  ADD COLUMN descripcion TEXT NOT NULL AFTER nombre,
  ADD COLUMN tipo_venta ENUM('estandar','a_tratar') NOT NULL DEFAULT 'estandar' AFTER descripcion,
  ADD COLUMN precio DECIMAL(10,2) DEFAULT NULL AFTER tipo_venta,
  ADD COLUMN destacado TINYINT(1) NOT NULL DEFAULT 0 AFTER precio,
  ADD COLUMN imagen VARCHAR(255) DEFAULT NULL AFTER destacado,
  ADD COLUMN created_at TIMESTAMP NULL DEFAULT NULL AFTER imagen,
  ADD COLUMN updated_at TIMESTAMP NULL DEFAULT NULL AFTER created_at;
