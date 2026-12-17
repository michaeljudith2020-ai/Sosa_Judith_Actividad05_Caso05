<?php
declare(strict_types=1);
namespace Acopio;

use PDO;
use PDOStatement;
use Throwable;

final class RepositorioPDO implements RepositorioCaso
{
    private PDO $db;

    public function __construct(array $config)
    {
        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset=utf8mb4";
        $this->db = new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public function buscar(string $codigo, bool $bloqueo = false): ?array
    {
        $sql = 'SELECT * FROM tickets WHERE codigo=?' . ($bloqueo ? ' FOR UPDATE' : '');
        return $this->consulta($sql, [$codigo])->fetch() ?: null;
    }

    public function consulta(string $sql, array $parametros = []): PDOStatement
    {
        $sentencia = $this->db->prepare($sql);
        foreach ($parametros as $i => $valor) {
            $tipo = match (true) {
                $valor === null => PDO::PARAM_NULL,
                is_int($valor) => PDO::PARAM_INT,
                default => PDO::PARAM_STR,
            };
            $sentencia->bindValue($i + 1, $valor, $tipo);
        }
        $sentencia->execute();
        return $sentencia;
    }

    public function atomico(callable $operacion): mixed
    {
        $this->db->beginTransaction();
        try {
            $resultado = $operacion();
            $this->db->commit();
            return $resultado;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }
}
