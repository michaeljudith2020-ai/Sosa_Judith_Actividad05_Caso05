<?php
declare(strict_types=1);
namespace Acopio;

abstract class ReporteCaso
{
    protected const COLUMNAS = ['Planta','Productor','Fecha del ticket','Ticket','Estado','Fruta (kg)','Descarte (kg)','Admitido (kg)'];

    public static function kg(int $gramos): string
    {
        return sprintf('%d.%03d',intdiv($gramos,1000),$gramos % 1000);
    }

    protected function tabla(array $filas): array
    {
        $renglones = [];
        $fruta = $descarte = $admitido = 0;
        foreach ($filas as $f) {
            $fruta += (int)$f['fruta_g'];
            $descarte += (int)$f['descarte_g'];
            $admitido += (int)$f['admitido_g'];
            $renglones[] = [$f['planta'],$f['productor'],$f['fecha'],$f['codigo'],$f['estado'],
                self::kg((int)$f['fruta_g']),self::kg((int)$f['descarte_g']),self::kg((int)$f['admitido_g'])];
        }
        $renglones[] = ['Total','','','','',self::kg($fruta),self::kg($descarte),self::kg($admitido)];
        return $renglones;
    }

    abstract public function render(array $filas): void;
}
