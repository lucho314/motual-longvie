-- Agregar columna uom_ a las tablas necesarias
-- Ejecutar este SQL en la base de datos

ALTER TABLE retencions ADD COLUMN uom_ DECIMAL(10,2) DEFAULT 0.00;

-- Actualizar registros existentes (opcional)
-- UPDATE retenciones_mensuales SET uom_ = 0.00 WHERE uom_ IS NULL;
-- UPDATE retenciones SET uom_ = 0.00 WHERE uom_ IS NULL;
