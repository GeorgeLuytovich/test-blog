<?php
declare(strict_types=1);

namespace shared\connection;

use PDO;
use PDOException;
use PDOStatement;

class Database
{
    private ?PDO $pdo = null;

    public function __construct(
        private readonly string $host,
        private readonly int $port,
        private readonly string $user,
        private readonly string $password,
        private readonly string $database,
    ) {
    }

    public function getPdo(): PDO
    {
        if ($this->pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $this->host,
                $this->port,
                $this->database,
            );

            $this->pdo = new PDO($dsn, $this->user, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return $this->pdo;
    }

    public function isConnected(): bool
    {
        try {
            $this->getPdo()->query('SELECT 1');

            return true;
        } catch (PDOException) {
            return false;
        }
    }

    /**
     * @param array<int|string, mixed> $params
     */
    public function fetchOne(string $sql, array $params = []): ?object
    {
        $result = $this->execute($sql, $params)->fetch();

        return $result === false ? null : $result;
    }

    /**
     * @param array<int|string, mixed> $params
     * @return object[]
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->execute($sql, $params)->fetchAll();
    }

    /**
     * @param array<int|string, mixed> $params
     */
    public function execute(string $sql, array $params = []): PDOStatement
    {
        $statement = $this->getPdo()->prepare($sql);
        $statement->execute($params);

        return $statement;
    }
}