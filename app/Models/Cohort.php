<?php

namespace App\Models;

use App\Core\Model;

class Cohort extends Model
{
    protected static string $table = 'cohorts';

    public static function create(string $name): int
    {
        return static::insertRow('cohorts', ['name' => $name]);
    }

    public static function update(int $id, string $name): bool
    {
        return static::updateRow('cohorts', $id, ['name' => $name]);
    }

    public static function active(string $orderBy = 'name ASC'): array
    {
        return static::db()->query("SELECT * FROM cohorts WHERE is_active = 1 ORDER BY {$orderBy}")->fetchAll();
    }

    public static function toggleActive(int $id): bool
    {
        $stmt = static::db()->prepare('UPDATE cohorts SET is_active = 1 - is_active WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
