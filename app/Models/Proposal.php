<?php

class Proposal
{
    private PDO $pdo;

    public function __construct(Database $db)
    {
        $this->pdo = $db->pdo();
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT id, title, description, created_at FROM proposals ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT id, title, description, created_at FROM proposals WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $title, string $description): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO proposals (title, description) VALUES (:title, :description)");
        $stmt->execute(['title' => $title, 'description' => $description]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, string $title, string $description): bool
    {
        $stmt = $this->pdo->prepare("UPDATE proposals SET title = :title, description = :description WHERE id = :id");
        return $stmt->execute(['id' => $id, 'title' => $title, 'description' => $description]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM proposals WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
