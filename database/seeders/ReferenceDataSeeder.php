<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Maps, servers, gallery categories and the categories of the demo:
 * the category types 3 (Structures) and 4 (Sites / Dungeons) with all their
 * categories, plus type 13 (Animals) with the one category "Radiant Hart" (202)
 * that the demo locations use.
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
