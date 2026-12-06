<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Country;
class CountrySeeder extends Seeder {
    public function run(): void { foreach (['Казахстан', 'Россия', 'США', 'Франция', 'Япония'] as $name) { Country::firstOrCreate(['name' => $name]); } }
}
