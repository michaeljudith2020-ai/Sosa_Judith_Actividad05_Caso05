<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $archivo = __DIR__.'/../config/database.php';
    if (!is_file($archivo)) {
        throw new RuntimeException('Falta config/database.php.');
    }
    $c = require $archivo;
    $db = new mysqli($c['host'],$c['user'],$c['password'],$c['database'],$c['port']);
    $db->set_charset('utf8mb4');
    $db->begin_transaction(MYSQLI_TRANS_START_READ_ONLY);
    $codigo = $argv[1] ?? 'T-41';
    $consultas = [
        'Ticket y lote' => 'SELECT t.codigo,t.estado,l.codigo AS lote,l.peso_g FROM tickets t JOIN lotes l ON l.id=t.lote_id WHERE t.codigo=?',
        'Versiones' => 'SELECT p.version,p.bruto_g,p.tara_g,p.descarte_g FROM pesadas p JOIN tickets t ON t.id=p.ticket_id WHERE t.codigo=? ORDER BY p.version',
        'Jabas y pesos guardados' => 'SELECT g.version,j.codigo,g.cantidad,g.peso_unidad_g FROM grupos_jabas g JOIN tipos_jaba j ON j.id=g.tipo_id JOIN tickets t ON t.id=g.ticket_id WHERE t.codigo=? ORDER BY g.version,g.tipo_id',
        'Constancia' => 'SELECT c.version,c.jabas_g,c.fruta_g,c.descarte_g,c.admitido_g FROM constancias c JOIN tickets t ON t.id=c.ticket_id WHERE t.codigo=?',
        'Historial' => 'SELECT m.version,m.accion,m.anterior,m.posterior,u.usuario,m.registrado_en FROM movimientos m JOIN tickets t ON t.id=m.ticket_id JOIN cuentas u ON u.id=m.actor_id WHERE t.codigo=? ORDER BY m.id',
    ];
    foreach ($consultas as $nombre => $sql) {
        $sentencia = $db->prepare($sql);
        $sentencia->bind_param('s',$codigo);
        $sentencia->execute();
        $filas = $sentencia->get_result()->fetch_all(MYSQLI_ASSOC);
        echo $nombre, PHP_EOL,
            json_encode($filas,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), PHP_EOL;
        $sentencia->close();
    }
    $db->commit();
    $db->close();
} catch (Throwable $error) {
    fwrite(STDERR,'Error en consulta de solo lectura: '.$error->getMessage().PHP_EOL);
    exit(1);
}
