SET NAMES utf8mb4;
USE caso05_aceitunas_judith;
START TRANSACTION;
INSERT INTO plantas VALUES (1,'La Yarada'),(2,'El Algarrobal');
INSERT INTO productores VALUES (1,'Rosa Mamani'),(2,'Luis Quispe');
INSERT INTO cuentas VALUES (1,'balanza_yarada','$2y$10$8pPqw.Mt1hXty17BE3GszeumQuzyEny3VUvLYxytxFs9w6ErOROQO'),(2,'jefe_yarada','$2y$10$Gca9HLT/XEnzbCP8HG1wOujtV0LzgG/pR0Qoz.jub5QDI817cUdnq'),(3,'jefe_algarrobal','$2y$10$MjAnFTuc5oGc/5h9hbilQOqzaDLQ4rZ7hQxbidnkoX0CXS1mSE696'),(4,'auditoria','$2y$10$QQxCJFE9Oo5xsmOiTtmGL.WIlUu08ou6w3jbrjgrp2isDQh7HWZnK');
INSERT INTO ambitos VALUES (1,1,'balanza'),(2,1,'jefe'),(3,2,'jefe'),(4,1,'auditoria');
INSERT INTO tipos_jaba VALUES (1,'J-1500',1500),(2,'J-1250',1250);
INSERT INTO lotes VALUES (7,1,'L-7',600000),(8,2,'L-8',200000);
INSERT INTO tickets VALUES
    (41,'T-41',1,1,7,'Z4A-123','2026-12-16','Pesado'),
    (42,'T-42',1,1,7,'Z4B-456','2026-12-16','Pendiente'),
    (51,'T-51',2,2,8,'Z4C-789','2026-12-16','Pesado');
INSERT INTO pesadas VALUES (41,1,5240000,3100000,95000),(51,1,2800000,2000000,10000);
INSERT INTO grupos_jabas VALUES (41,1,1,80,1500),(41,1,2,20,1250),(51,1,2,10,1250);
INSERT INTO movimientos (ticket_id,version,actor_id,accion,anterior,posterior,registrado_en)
VALUES (41,1,1,'Pesada','Pendiente','Pesado','2026-12-16 09:00:00');
COMMIT;
