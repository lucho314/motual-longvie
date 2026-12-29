-- Agregar columna adel_vaca a las tablas necesarias
-- Ejecutar este SQL en la base de datos

ALTER TABLE retencions ADD COLUMN adel_vaca DECIMAL(10,2) DEFAULT 0.00;

-- Actualizar registros existentes (opcional)
-- UPDATE retenciones_mensuales SET adel_vaca = 0.00 WHERE adel_vaca IS NULL;
-- UPDATE retenciones SET adel_vaca = 0.00 WHERE adel_vaca IS NULL;
