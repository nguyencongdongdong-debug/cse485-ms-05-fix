<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class CategoryModel
{
    public function __construct(
        private readonly PDO $pdo
    ) {
    }

    public function all(): array
    {
        $statement = $this->pdo->query(
            'SELECT id, name, description, created_at, updated_at
             FROM categories
             ORDER BY name ASC, id ASC'
        );

        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, description, created_at, updated_at
             FROM categories
             WHERE id = :id'
        );

        $statement->execute(['id' => $id]);

        $category = $statement->fetch();

        return $category === false ? null : $category;
    }

    public function create(
        string $name,
        ?string $description
    ): int {
        $statement = $this->pdo->prepare(
            'INSERT INTO categories (name, description)
             VALUES (:name, :description)'
        );

        $statement->execute([
            'name' => $name,
            'description' => $description,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(
        int $id,
        string $name,
        ?string $description
    ): bool {
        $statement = $this->pdo->prepare(
            'UPDATE categories
             SET name = :name,
                 description = :description
             WHERE id = :id'
        );

        return $statement->execute([
            'id' => $id,
            'name' => $name,
            'description' => $description,
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM categories WHERE id = :id'
        );

        return $statement->execute(['id' => $id]);
    }

    public function nameExists(
        string $name,
        ?int $ignoreId = null
    ): bool {
        $sql = 'SELECT COUNT(*)
                FROM categories
                WHERE name = :name';

        $parameters = ['name' => $name];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :ignore_id';
            $parameters['ignore_id'] = $ignoreId;
        }

        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);

        return (int) $statement->fetchColumn() > 0;
    }
}
