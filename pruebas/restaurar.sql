-- Base académica del caso. Elimina resultados de los ensayos en esta base.
USE caso05_aceitunas_judith;
DROP TRIGGER IF EXISTS prueba_p07;
START TRANSACTION;
DELETE FROM constancias;
DELETE FROM movimientos;
DELETE FROM grupos_jabas;
DELETE FROM pesadas;
UPDATE tickets SET estado='Pesado' WHERE id IN (41,51);
UPDATE tickets SET estado='Pendiente' WHERE id=42;
UPDATE lotes SET peso_g=600000 WHERE id=7;
UPDATE lotes SET peso_g=200000 WHERE id=8;
UPDATE tipos_jaba SET peso_actual_g=1500 WHERE id=1;
UPDATE tipos_jaba SET peso_actual_g=1250 WHERE id=2;
INSERT INTO pesadas VALUES (41,1,5240000,3100000,95000),(51,1,2800000,2000000,10000);
INSERT INTO grupos_jabas VALUES (41,1,1,80,1500),(41,1,2,20,1250),(51,1,2,10,1250);
INSERT INTO movimientos (ticket_id,version,actor_id,accion,anterior,posterior,registrado_en)
VALUES (41,1,1,'Pesada','Pendiente','Pesado','2026-12-16 09:00:00');
COMMIT;
