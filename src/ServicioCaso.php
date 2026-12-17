<?php
declare(strict_types=1);
namespace Acopio;

final class ServicioCaso
{
    public function __construct(private RepositorioCaso $repo) {}

    public function rol(int $actor, int $planta): ?string
    {
        $rol = $this->repo->consulta('SELECT rol FROM ambitos WHERE cuenta_id=? AND planta_id=?',
            [$actor,$planta])->fetchColumn();
        return $rol === false ? null : $rol;
    }

    public function autorizar(int $actor, array $ticket, string $accion): string
    {
        $rol = $this->rol($actor,(int)$ticket['planta_id']);
        $valido = match ($accion) {
            'ver' => $rol !== null,
            'pesar' => $rol === 'balanza',
            'aceptar','repesaje' => $rol === 'jefe',
            default => false,
        };
        if (!$valido) {
            throw new ErrorCaso('Acceso denegado para este ticket y tu ámbito de planta.',403);
        }
        return $rol;
    }

    public function ticket(string $codigo, bool $bloqueo = false): array
    {
        return $this->repo->buscar($codigo,$bloqueo) ?? throw new ErrorCaso('Ticket no encontrado.',404);
    }

    public function operar(int $actor, string $codigo, string $accion, array $datos): void
    {
        $this->autorizar($actor,$this->ticket($codigo),$accion);
        $this->repo->atomico(function () use ($actor,$codigo,$accion,$datos): void {
            $t = $this->ticket($codigo,true);
            $this->autorizar($actor,$t,$accion);
            $id = (int)$t['id'];
            $ultima = $this->repo->consulta(
                'SELECT * FROM pesadas WHERE ticket_id=? ORDER BY version DESC LIMIT 1 FOR UPDATE',[$id]
            )->fetch();
            if ($accion === 'pesar') {
                if (!in_array($t['estado'],['Pendiente','Revision'],true)) {
                    throw new ErrorCaso('La captura requiere un ticket Pendiente o en Revisión.',409);
                }
                $version = (int)($ultima['version'] ?? 0) + 1;
                $this->guardarPesada($id,$version,$datos);
                [$nuevo,$evento,$detalle] = ['Pesado','Pesada',null];
            } else {
                if ($t['estado'] !== 'Pesado' || !$ultima) {
                    throw new ErrorCaso('El ticket debe estar Pesado. Si ya fue resuelto, abre su constancia para reimprimir.',409);
                }
                $version = (int)$ultima['version'];
                if ($accion === 'repesaje') {
                    [$nuevo,$evento,$detalle] = ['Revision','Repesaje',$datos['motivo']];
                } else {
                    [$nuevo,$evento] = $this->aceptarPesaje($t,$ultima,$datos['descarte']);
                    $detalle = null;
                }
            }
            $this->repo->consulta('UPDATE tickets SET estado=? WHERE id=?',[$nuevo,$id]);
            // Debe ser la última escritura para que la prueba P07 compruebe la reversión.
            $this->repo->consulta(
                'INSERT INTO movimientos (ticket_id,version,actor_id,accion,anterior,posterior,detalle)
                 VALUES (?,?,?,?,?,?,?)',[$id,$version,$actor,$evento,$t['estado'],$nuevo,$detalle]
            );
        });
    }

    private function guardarPesada(int $id, int $version, array $datos): void
    {
        $tipos = $this->repo->consulta('SELECT id,peso_actual_g FROM tipos_jaba ORDER BY id FOR UPDATE')
            ->fetchAll();
        $jabas = [];
        $pesoJabas = 0;
        foreach ($tipos as $tipo) {
            $cantidad = $datos['jabas'][$tipo['id']] ?? 0;
            if ($cantidad > 0) {
                $peso = (int)$tipo['peso_actual_g'];
                $jabas[] = [$id,$version,(int)$tipo['id'],$cantidad,$peso];
                $pesoJabas += $cantidad * $peso;
            }
        }
        if (!$jabas || count($jabas) !== count($datos['jabas'])) {
            throw new ErrorCaso('Registra al menos un grupo de jabas de un tipo válido.',409);
        }

        $this->fruta($datos['bruto'],$datos['tara'],$pesoJabas,$datos['descarte']);
        $this->repo->consulta('INSERT INTO pesadas VALUES (?,?,?,?,?)',
            [$id,$version,$datos['bruto'],$datos['tara'],$datos['descarte']]);
        foreach ($jabas as $linea) {
            $this->repo->consulta('INSERT INTO grupos_jabas VALUES (?,?,?,?,?)',$linea);
        }
    }

    private function fruta(int $bruto, int $tara, int $jabas, int $descarte): int
    {
        $fruta = $bruto - $tara - $jabas;
        if ($tara < 1 || $fruta < 1 || $descarte < 0 || $descarte > $fruta) {
            throw new ErrorCaso('La fruta debe pesar más de cero y el descarte debe estar entre cero y el peso de fruta.',409);
        }
        return $fruta;
    }

    private function aceptarPesaje(array $t, array $pesada, int $descarte): array
    {
        $id = (int)$t['id'];
        $version = (int)$pesada['version'];
        $grupos = $this->repo->consulta(
            'SELECT cantidad,peso_unidad_g FROM grupos_jabas WHERE ticket_id=? AND version=? FOR UPDATE',
            [$id,$version]
        )->fetchAll();
        if (!$grupos) {
            throw new ErrorCaso('La pesada vigente requiere jabas registradas.',409);
        }
        $jabas = 0;
        foreach ($grupos as $grupo) {
            $jabas += (int)$grupo['cantidad'] * (int)$grupo['peso_unidad_g'];
        }
        $fruta = $this->fruta((int)$pesada['bruto_g'],(int)$pesada['tara_g'],$jabas,$descarte);
        $admitido = $fruta - $descarte;
        $lote = (int)$t['lote_id'];
        $this->repo->consulta(
            'INSERT INTO constancias (ticket_id,version,lote_id,jabas_g,fruta_g,descarte_g,admitido_g)
             VALUES (?,?,?,?,?,?,?)',[$id,$version,$lote,$jabas,$fruta,$descarte,$admitido]
        );
        if ($admitido > 0) {
            $this->repo->consulta('UPDATE lotes SET peso_g=peso_g+? WHERE id=?',[$admitido,$lote]);
            return ['Recibido','Recepcion'];
        }
        return ['Rechazado','Rechazo'];
    }

    public function resumen(int $actor, ?int $planta, ?int $productor, ?string $fecha): array
    {
        $ambito = $this->repo->consulta("SELECT planta_id FROM ambitos WHERE cuenta_id=? AND rol='auditoria'",[$actor])
            ->fetchAll(\PDO::FETCH_COLUMN);
        if (!$ambito || ($planta !== null && !in_array($planta,array_map('intval',$ambito),true))) {
            throw new ErrorCaso('El resumen requiere un ámbito de Auditoría autorizado.',403);
        }
        $consulta = $this->repo->consulta('CALL resumen_acopio(?,?,?,?)',[$actor,$planta,$productor,$fecha]);
        $filas = $consulta->fetchAll();
        $consulta->closeCursor();
        return $filas;
    }
}
