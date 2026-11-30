<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Tenda', 'description' => 'Tenda dome berbagai kapasitas untuk pelindung dari cuaca'],
            ['name' => 'Carrier', 'description' => 'Tas gunung / ransel berbagai kapasitas liter'],
            ['name' => 'Sleeping Bag', 'description' => 'Kantong tidur polar dan bulu angsa tahan dingin'],
            ['name' => 'Matras', 'description' => 'Alas tidur gulung, foil, dan tiup'],
            ['name' => 'Kompor & Nesting', 'description' => 'Peralatan memasak outdoor portable'],
            ['name' => 'Penerangan', 'description' => 'Headlamp, senter, dan lentera tenda'],
            ['name' => 'Pakaian', 'description' => 'Jaket gunung waterproof, windbreaker, dan jas hujan'],
            ['name' => 'Aksesori', 'description' => 'Trekking pole, sarung tangan, gaiter, dan pelindung ransel'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
