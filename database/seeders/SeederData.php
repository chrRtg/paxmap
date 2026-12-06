<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

/**
 * Helpers shared by the seeders: read the JSON files and insert rows once.
 */
trait SeederData
{
    protected function data(string $name): array
    {
        $path = database_path("seeders/data/{$name}.json");

        return json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * Insert rows in chunks and leave rows with an existing id alone.
     */
    protected function insertRows(string $table, array $rows): void
    {
        $now = now();

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table($table)->insertOrIgnore(array_map(
                fn (array $row) => $row + ['created_at' => $now, 'updated_at' => $now],
                $chunk,
            ));
        }
    }
}
