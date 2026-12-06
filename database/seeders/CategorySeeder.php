<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;
class CategorySeeder extends Seeder {
    public function run(): void { foreach (['Боевик', 'Комедия', 'Драма', 'Фантастика', 'Ужасы', 'Мультфильмы'] as $name) { Category::firstOrCreate(['name' => $name]); } }
}
