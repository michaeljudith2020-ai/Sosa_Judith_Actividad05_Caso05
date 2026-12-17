-- Inyección controlada de falla de persistencia en la base académica.
USE caso05_aceitunas_judith;
DROP TRIGGER IF EXISTS prueba_p07;
DELIMITER //
CREATE TRIGGER prueba_p07 BEFORE INSERT ON movimientos FOR EACH ROW
BEGIN
    IF NEW.ticket_id=41 AND NEW.accion='Recepcion' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='P07: falla controlada al guardar movimiento';
    END IF;
END//
DELIMITER ;
