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
}
