<?php
declare(strict_types=1);

use Acopio\{Entrada,ErrorCaso,RepositorioPDO,ServicioCaso,ReporteCaso,ReporteVista,ReporteCsv};

function h(mixed $valor): string
{
    return htmlspecialchars((string)$valor,ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8');
}

function campo(string $nombre): string
{
    return is_string($_POST[$nombre] ?? null) ? trim($_POST[$nombre]) : '';
}

function volver(string $ruta = 'index.php'): never
{
    header('Location: '.$ruta,true,303);
    exit;
}

session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$cuenta = $_SESSION['cuenta'] ?? null;
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);
$vista = $_GET['vista'] ?? '';
$ticket = $constancia = $errorVista = $planta = $productor = $fecha = null;
$roles = $tickets = $pesadas = $grupos = $catalogo = $movimientos = $plantas = $productores = $filas = [];

$loader = __DIR__.'/../vendor/autoload.php';
$config = __DIR__.'/../config/database.php';
if (!is_file($loader) || !is_file($config)) {
    http_response_code(503);
    $errorVista = 'Desde CMD ejecuta composer install y crea config/database.php desde config/ejemplo.php. Revisa la guía.';
    require __DIR__.'/../vistas/inicio.php';
    exit;
}
require $loader;

try {
    $post = $_SERVER['REQUEST_METHOD'] === 'POST';
    $accion = campo('accion');
    if ($post && !$cuenta && $accion !== 'entrar') {
        volver();
    }
    if ($post && !hash_equals($_SESSION['csrf'],campo('csrf'))) {
        throw new ErrorCaso('Formulario vencido. Abre de nuevo la página.',403);
    }

    $repo = new RepositorioPDO(require $config);
    $servicio = new ServicioCaso($repo);

    if ($post && $accion === 'entrar' && !$cuenta) {
        $fila = $repo->consulta('SELECT id,usuario,clave_hash FROM cuentas WHERE usuario=?',[campo('usuario')])->fetch();
        if (!$fila || !password_verify(campo('clave'),$fila['clave_hash'])) {
            throw new ErrorCaso('Usuario o clave incorrectos.',403);
        }
        unset($fila['clave_hash']);
        session_regenerate_id(true);
        $_SESSION = ['cuenta'=>$fila,'csrf'=>bin2hex(random_bytes(32))];
        volver();
    }
    if ($post && $accion === 'salir') {
        $_SESSION = [];
        session_regenerate_id(true);
        volver();
    }

    if ($cuenta) {
        $actor = (int)$cuenta['id'];
        $roles = $repo->consulta('SELECT a.planta_id,a.rol,p.nombre FROM ambitos a JOIN plantas p ON p.id=a.planta_id
            WHERE a.cuenta_id=? ORDER BY p.nombre',[$actor])->fetchAll();

        if ($post) {
            $codigo = Entrada::codigo($_POST['codigo'] ?? '');
            $datos = match ($accion) {
                'aceptar' => ['descarte'=>Entrada::entero($_POST['descarte'] ?? null,'Descarte')],
                'repesaje' => ['motivo'=>campo('motivo')],
                'pesar' => [
                    'bruto'=>Entrada::entero($_POST['bruto'] ?? null,'Bruto',1),
                    'tara'=>Entrada::entero($_POST['tara'] ?? null,'Tara',1),
                    'descarte'=>Entrada::entero($_POST['descarte'] ?? null,'Descarte'),
                    'jabas'=>[],
                ],
                default => throw new ErrorCaso('Operación desconocida.',400),
            };
            if ($accion === 'repesaje' && ($datos['motivo'] === '' || strlen($datos['motivo']) > 200)) {
                throw new ErrorCaso('Indica un motivo de hasta 200 bytes.',400);
            }
            if ($accion === 'pesar') {
                if (!is_array($_POST['jabas'] ?? null)) {
                    throw new ErrorCaso('Indica las cantidades de jabas.',400);
                }
                foreach ($_POST['jabas'] as $tipo => $cantidad) {
                    if ($cantidad !== '') {
                        $datos['jabas'][Entrada::entero($tipo,'Tipo',1)] = Entrada::entero($cantidad,'Cantidad de jabas',1,1000000);
                    }
                }
            }
            $servicio->operar($actor,$codigo,$accion,$datos);
            $_SESSION['mensaje'] = 'Operación confirmada.';
            volver('index.php?ticket='.rawurlencode($codigo));
        }

        if ($vista === 'resumen' || $vista === 'csv') {
            $planta = ($_GET['planta'] ?? '') === '' ? null : Entrada::entero($_GET['planta'],'Planta',1);
            $productor = ($_GET['productor'] ?? '') === '' ? null : Entrada::entero($_GET['productor'],'Productor',1);
            $fecha = Entrada::fecha($_GET['fecha'] ?? '');
            $filas = $servicio->resumen($actor,$planta,$productor,$fecha);
            if ($vista === 'csv') {
                (new ReporteCsv())->render($filas);
                exit;
            }
            $plantas = array_filter($roles,static fn(array $r): bool => $r['rol'] === 'auditoria');
            $productores = $repo->consulta(
                "SELECT DISTINCT p.id,p.nombre FROM productores p JOIN tickets t ON t.productor_id=p.id
                 JOIN ambitos a ON a.planta_id=t.planta_id AND a.cuenta_id=? AND a.rol='auditoria' ORDER BY p.nombre",
                [$actor]
            )->fetchAll();
        } elseif (isset($_GET['ticket'])) {
            $ticket = $servicio->ticket(Entrada::codigo($_GET['ticket']));
            $rol = $servicio->autorizar($actor,$ticket,'ver');
            $id = (int)$ticket['id'];
            $referencias = $repo->consulta(
                'SELECT l.codigo AS lote,l.peso_g,pl.nombre AS planta,p.nombre AS productor
                 FROM tickets t JOIN plantas pl ON pl.id=t.planta_id
                 JOIN productores p ON p.id=t.productor_id JOIN lotes l ON l.id=t.lote_id WHERE t.id=?',[$id]
            )->fetch();
            $pesadas = $repo->consulta('SELECT * FROM pesadas WHERE ticket_id=? ORDER BY version DESC',[$id])->fetchAll();
            $grupos = $repo->consulta(
                'SELECT g.*,j.codigo FROM grupos_jabas g JOIN tipos_jaba j ON j.id=g.tipo_id
                 WHERE g.ticket_id=? ORDER BY g.version DESC,g.tipo_id',[$id])->fetchAll();
            $catalogo = $repo->consulta('SELECT * FROM tipos_jaba ORDER BY id')->fetchAll();
            $constancia = $repo->consulta('SELECT * FROM constancias WHERE ticket_id=?',[$id])->fetch() ?: null;
            $movimientos = $repo->consulta(
                'SELECT m.*,u.usuario FROM movimientos m JOIN cuentas u ON u.id=m.actor_id
                 WHERE m.ticket_id=? ORDER BY m.id',[$id])->fetchAll();
        } else {
            $tickets = $repo->consulta(
                'SELECT t.codigo,t.estado,p.nombre AS planta FROM tickets t
                 JOIN plantas p ON p.id=t.planta_id JOIN ambitos a ON a.planta_id=t.planta_id AND a.cuenta_id=?
                 ORDER BY t.codigo',[$actor]
            )->fetchAll();
        }
    }
} catch (ErrorCaso $error) {
    http_response_code($error->getCode());
    $errorVista = $error->getMessage();
} catch (Throwable $error) {
    error_log((string)$error);
    http_response_code(500);
    $errorVista = 'La operación no pudo confirmarse. Si era una escritura, la transacción se revirtió.';
}
require __DIR__.'/../vistas/inicio.php';
