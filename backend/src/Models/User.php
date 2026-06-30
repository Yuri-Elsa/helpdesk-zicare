<?php

namespace App\Models;

use App\Config\Database;

class User
{
    public static function create(array $data): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO users (name, role_id, rumah_sakit_id, identifier)
             VALUES (:name, :role_id, :rumah_sakit_id, :identifier)
             RETURNING id, identifier'
        );

        $identifier = bin2hex(random_bytes(16));

        $stmt->execute([
            'name' => $data['name'],
            'role_id' => $data['role_id'],
            'rumah_sakit_id' => $data['rumah_sakit_id'],
            'identifier' => $identifier,
        ]);

        return $stmt->fetch();
    }

    public static function findRoleName(int $roleId): ?string
    {
        $db = Database::connect();
        $stmt = $db->prepare('SELECT name FROM roles WHERE id = :id');
        $stmt->execute(['id' => $roleId]);
        $row = $stmt->fetch();
        return $row['name'] ?? null;
    }

    public static function findRumahSakitName(int $rsId): ?string
    {
        $db = Database::connect();
        $stmt = $db->prepare('SELECT name FROM rumah_sakit WHERE id = :id');
        $stmt->execute(['id' => $rsId]);
        $row = $stmt->fetch();
        return $row['name'] ?? null;
    }

    public static function allRoles(): array
    {
        $db = Database::connect();
        return $db->query('SELECT id, name FROM roles ORDER BY name')->fetchAll();
    }

    public static function allRumahSakit(): array
    {
        $db = Database::connect();
        return $db->query('SELECT id, name FROM rumah_sakit ORDER BY name')->fetchAll();
    }
}
