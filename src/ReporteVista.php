<?php
declare(strict_types=1);
namespace Acopio;

final class ReporteVista extends ReporteCaso
{
    public function render(array $filas): void
    {
        $columnas = self::COLUMNAS;
        $renglones = $this->tabla($filas);
        require __DIR__.'/../vistas/reporte.php';
    }
}
