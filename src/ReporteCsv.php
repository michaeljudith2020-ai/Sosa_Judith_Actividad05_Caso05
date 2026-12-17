<?php
declare(strict_types=1);
namespace Acopio;

final class ReporteCsv extends ReporteCaso
{
    public function render(array $filas): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="resumen-acopio.csv"');
        $salida = fopen('php://output','wb');
        fputcsv($salida,self::COLUMNAS,',','"','');
        foreach ($this->tabla($filas) as $fila) {
            fputcsv($salida,$fila,',','"','');
        }
        fclose($salida);
    }
}
