<?php
/**
 * Clase DB (singleton) - Conexión segura a MySQL usando PDO.
 * Expone: insertSeguro(), updateSeguro(), deleteSeguro() y query().
 */
class DB
{
    private static ?DB $instancia = null;
    private PDO $pdo;

    // Ajustar si WAMP usa otra clave para root
    private const HOST = 'localhost';
    private const BD   = 'productosdb';
    private const USER = 'root';
    private const PASS = '';

    private function __construct()
    {
        $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::BD . ';charset=utf8mb4';
        $this->pdo = new PDO($dsn, self::USER, self::PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    /** Devuelve la única instancia de la conexión. */
    public static function getInstance(): DB
    {
        if (self::$instancia === null) {
            self::$instancia = new DB();
        }
        return self::$instancia;
    }

    /** Ejecuta un SELECT (o cualquier SQL) con parámetros preparados y devuelve las filas. */
    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** INSERT preparado. Devuelve el id insertado. */
    public function insertSeguro(string $tabla, array $datos): int
    {
        $columnas = array_keys($datos);
        $marcas   = array_map(fn($c) => ':' . $c, $columnas);
        $sql = "INSERT INTO `$tabla` (`" . implode('`,`', $columnas) . "`) VALUES (" . implode(',', $marcas) . ")";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($datos);
        return (int) $this->pdo->lastInsertId();
    }

    /** UPDATE preparado por id. Devuelve true si la sentencia se ejecutó. */
    public function updateSeguro(string $tabla, array $datos, int $id): bool
    {
        $sets = array_map(fn($c) => "`$c` = :$c", array_keys($datos));
        $sql  = "UPDATE `$tabla` SET " . implode(', ', $sets) . " WHERE id = :_id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datos + ['_id' => $id]);
    }

    /** DELETE preparado por id. Devuelve filas afectadas. */
    public function deleteSeguro(string $tabla, int $id): int
    {
        $stmt = $this->pdo->prepare("DELETE FROM `$tabla` WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount();
    }
}
