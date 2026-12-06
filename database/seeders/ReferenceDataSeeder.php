<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Maps, servers, gallery categories and ALL category types with ALL their
 * categories (only the locations of the demo are limited, see LocationSeeder).
 *
 * The icons of the categories (column `file`) are not part of the repository,
 * see the README.
 */
class ReferenceDataSeeder extends Seeder
{
    use SeederData;

    public function run(): void
    {
        $this->insertRows('maps', $this->data('maps'));
        $this->insertRows('pdservers', $this->data('pdservers'));
        $this->insertRows('pdgallerycategories', $this->data('pdgallerycategories'));
        $this->insertRows('categorytypes', $this->data('categorytypes'));
        $this->insertRows('categories', $this->data('categories'));
    }
}
