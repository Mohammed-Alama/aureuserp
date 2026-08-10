<?php

namespace Webkul\Support\Database\Dialects;

class SqliteDialect implements DatabaseDialect
{
    public function jsonArrayAgg(string $column): string
    {
        return "json_group_array($column)";
    }

    public function monthBucket(string $column): string
    {
        return "strftime('%Y-%m', $column)";
    }

    public function alterColumnType(string $table, string $column, string $blueprintMethod, string $postgresType, string $postgresUsing): void
    {
        // SQLite does not support altering column types directly in the same way,
        // and Laravel's Schema builder handles it transparently when using Doctrine DBAL.
        // For tests/local we can mostly ignore this or rely on Laravel's schema.
    }

    public function syncSequences(): void
    {
        // SQLite autoincrements handle explicit inserts well enough for testing
    }

    public function caseInsensitiveEquals(string $column): string
    {
        return "LOWER($column) = LOWER(?)";
    }
}
