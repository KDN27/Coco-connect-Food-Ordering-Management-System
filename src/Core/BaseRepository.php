<?php

declare(strict_types=1);

namespace CocoConnect\Core;

use PDO;
use PDOStatement;

/**
 * Abstract base repository encapsulating PDO query execution, transactions,
 * and polymorphic entity hydration.
 *
 * OOP Pillars:
 * - Abstraction: isolates raw PDO persistence details from services and controllers.
 * - Inheritance & Polymorphism: subclasses define getTableName() and hydrate()
 *   so inherited helpers like findById() and countAll() behave polymorphically.
 */
abstract class BaseRepository
{
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    abstract protected function getTableName(): string;

    abstract protected function hydrate(array $row): BaseEntity;

    public function findById(int $id): ?BaseEntity
    {
        $table = $this->getTableName();
        $row = $this->fetchOne("SELECT * FROM {$table} WHERE id = :id LIMIT 1", ['id' => $id]);

        return $row !== null ? $this->hydrate($row) : null;
    }

    public function countAll(): int
    {
        $table = $this->getTableName();

        return (int) $this->pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
    }

    public function beginTransaction(): void
    {
        if (!$this->pdo->inTransaction()) {
            $this->pdo->beginTransaction();
        }
    }

    public function commit(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->commit();
        }
    }

    public function rollBack(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    public function inTransaction(): bool
    {
        return $this->pdo->inTransaction();
    }

    /**
     * @param  array<string, mixed> $params
     * @return array<int, array<string, mixed>>
     */
    protected function fetchAll(string $sql, array $params = []): array
    {
        $statement = $this->executeQuery($sql, $params);

        return $statement->fetchAll();
    }

    /**
     * @param  array<string, mixed> $params
     * @return array<string, mixed>|null
     */
    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $statement = $this->executeQuery($sql, $params);
        $row = $statement->fetch();

        return is_array($row) ? $row : null;
    }

    /**
     * @param array<string, mixed> $params
     */
    protected function fetchScalar(string $sql, array $params = []): mixed
    {
        $statement = $this->executeQuery($sql, $params);

        return $statement->fetchColumn();
    }

    /**
     * @param array<string, mixed> $params
     */
    protected function executeStatement(string $sql, array $params = []): int
    {
        $statement = $this->executeQuery($sql, $params);

        return $statement->rowCount();
    }

    /**
     * @param array<string, mixed> $params
     */
    protected function executeQuery(string $sql, array $params = []): PDOStatement
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement;
    }
}
