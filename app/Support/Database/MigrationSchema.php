<?php

namespace App\Support\Database;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class MigrationSchema
{
    public static function hasTable(string $table): bool
    {
        $connection = DB::connection();

        if ($connection->getDriverName() !== 'pgsql') {
            return Schema::hasTable($table);
        }

        $tableName = $connection->selectOne(
            'SELECT to_regclass(?) AS table_name',
            [$table]
        )->table_name;

        return $tableName !== null;
    }
}
