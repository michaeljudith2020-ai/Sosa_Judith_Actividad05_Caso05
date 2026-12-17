USE caso05_aceitunas_judith;
SELECT t.codigo,t.estado,t.fecha,l.codigo AS lote,l.peso_g AS lote_g
FROM tickets t JOIN lotes l ON l.id=t.lote_id WHERE t.id=41;
SELECT version,bruto_g,tara_g,descarte_g FROM pesadas WHERE ticket_id=41 ORDER BY version;
SELECT g.version,j.codigo,g.cantidad,g.peso_unidad_g, j.peso_actual_g
FROM grupos_jabas g JOIN tipos_jaba j ON j.id=g.tipo_id
WHERE g.ticket_id=41 ORDER BY g.version,g.tipo_id;
SELECT COUNT(*) AS numero_constancias FROM constancias WHERE ticket_id=41;
SELECT version,jabas_g,fruta_g,descarte_g,admitido_g FROM constancias WHERE ticket_id=41;
SELECT m.version,m.accion,m.anterior,m.posterior,u.usuario,m.detalle,m.registrado_en
FROM movimientos m JOIN cuentas u ON u.id=m.actor_id WHERE m.ticket_id=41 ORDER BY m.id;
