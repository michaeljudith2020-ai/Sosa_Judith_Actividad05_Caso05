USE caso05_aceitunas_judith;
DROP PROCEDURE IF EXISTS resumen_acopio;
DELIMITER //
CREATE PROCEDURE resumen_acopio(IN p_cuenta INT, IN p_planta INT, IN p_productor INT, IN p_fecha DATE)
SQL SECURITY INVOKER
READS SQL DATA
BEGIN
    SELECT pl.nombre AS planta, pr.nombre AS productor, t.fecha, t.codigo, t.estado,
           c.fruta_g, c.descarte_g, c.admitido_g
    FROM constancias c
    JOIN tickets t ON t.id=c.ticket_id
    JOIN plantas pl ON pl.id=t.planta_id
    JOIN productores pr ON pr.id=t.productor_id
    JOIN ambitos a ON a.cuenta_id=p_cuenta AND a.planta_id=t.planta_id AND a.rol='auditoria'
    WHERE t.estado IN ('Recibido','Rechazado')
      AND (p_planta IS NULL OR t.planta_id=p_planta)
      AND (p_productor IS NULL OR t.productor_id=p_productor)
      AND (p_fecha IS NULL OR t.fecha=p_fecha)
    ORDER BY pl.nombre,pr.nombre,t.fecha,t.codigo;
END//
DELIMITER ;
