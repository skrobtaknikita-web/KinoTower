<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Gender;
class GenderSeeder extends Seeder {
    public function run(): void { foreach (['Мужской', 'Женский'] as $name) { Gender::firstOrCreate(['name' => $name]); } }
}
