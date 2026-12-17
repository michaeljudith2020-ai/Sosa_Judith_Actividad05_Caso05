<?php
declare(strict_types=1);
namespace Acopio;

final class Entrada
{
    public static function entero(mixed $valor, string $campo, int $min = 0, int $max = 1000000000): int
    {
        if ((!is_int($valor) && !is_string($valor)) ||
            !preg_match('/^[0-9]{1,10}$/D', (string)$valor) ||
            (float)$valor > $max || (int)$valor < $min) {
            throw new ErrorCaso("$campo debe ser un entero entre $min y $max.", 400);
        }
        return (int)$valor;
    }

    public static function codigo(mixed $valor): string
    {
        $codigo = is_string($valor) ? strtoupper(trim($valor)) : '';
        if (!preg_match('/^T-[0-9]{1,10}$/D', $codigo)) {
            throw new ErrorCaso('Indica un código de ticket válido, como T-41.', 400);
        }
        return $codigo;
    }

    public static function fecha(mixed $valor): ?string
    {
        if ($valor === '') {
            return null;
        }
        if (!is_string($valor) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D',$valor,$partes) ||
            (int)$partes[1] < 1000 || !checkdate((int)$partes[2],(int)$partes[3],(int)$partes[1])) {
            throw new ErrorCaso('Fecha inválida.',400);
        }
        return $valor;
    }
}
