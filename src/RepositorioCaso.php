<?php
declare(strict_types=1);
namespace Acopio;

use PDOStatement;

interface RepositorioCaso
{
    public function buscar(string $codigo, bool $bloqueo = false): ?array;
    public function consulta(string $sql, array $parametros = []): PDOStatement;
    public function atomico(callable $operacion): mixed;
}
