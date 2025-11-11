<?php

declare(strict_types=1);

namespace App\Core;

use Exception;
use PDO;
use PDOException;

class Database
{
    private ?PDO $pdo = null;

    private static array $config = [
        'host' => 'localhost',
        'dbname' => 'db',
        'charset' => 'utf8mb4',
        'username' => 'root',
        'password' => ''
    ];

    public function __construct()
    {
        try {
            $config = self::$config;

            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                $config['host'],
                $config['dbname'],
                $config['charset']
            );

            $this->pdo = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function config(
        string $host,
        string $dbname,
        string $username,
        string $password,
        string $charset = 'utf8mb4',
    ): void {
        self::$config = [
            'host' => $host,
            'dbname' => $dbname,
            'charset' => $charset,
            'username' => $username,
            'password' => $password
        ];
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    public function list(string $table, array $columns = ['*']): array
    {
        $columns = \implode(', ', $columns);

        $query = "SELECT $columns FROM $table";

        $statement = $this->pdo->prepare($query);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function find(string $table, array $conditions, array $columns = ['*'], bool $fetchAll = false): array
    {
        $columns = implode(', ', $columns);
        $whereClause = implode(
            ' AND ',
            array_map(fn($field) => "`$field` = :$field", array_keys($conditions))
        );

        $query = "SELECT $columns FROM `$table` WHERE $whereClause";
        $statement = $this->pdo->prepare($query);
        $statement->execute($conditions);

        return $fetchAll
            ? $statement->fetchAll()
            : ($statement->fetch() ?: []);
    }


    public function insert(string $table, array $data): int
    {
        $columns = implode(', ', array_map(fn($col) => "`$col`", array_keys($data)));
        $placeholders = implode(', ', array_map(fn($col) => ":$col", array_keys($data)));

        $query = "INSERT INTO `$table` ($columns) VALUES ($placeholders)";
        $statement = $this->pdo->prepare($query);
        $statement->execute($data);

        return (int) $this->pdo->lastInsertId();
    }


    public function update(string $table, int $id, array $data): bool
    {
        $setClause = implode(', ', array_map(fn($col) => "`$col` = :$col", array_keys($data)));

        $query = "UPDATE `$table` SET $setClause WHERE `id` = :id";
        $statement = $this->pdo->prepare($query);

        $data['id'] = $id;

        $statement->execute($data);
        return $statement->rowCount() > 0;
    }

    public function delete(string $table, int $id): bool
    {
        $query = "DELETE FROM `$table` WHERE `id` = :id";
        $statement = $this->pdo->prepare($query);

        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function runTransaction(callable $transaction): void
    {
        try {
            $this->pdo->beginTransaction();

            $transaction();

            $this->pdo->commit();
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
