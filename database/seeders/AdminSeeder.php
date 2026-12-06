<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Admin;
class AdminSeeder extends Seeder {
 public function run(): void {
 $password = env('ADMIN_PASSWORD');
 if (!$password || strlen($password) < 12) { throw new \RuntimeException('Set ADMIN_PASSWORD (at least 12 characters) in .env'); }
 Admin::firstOrCreate(['email' => env('ADMIN_EMAIL', 'admin@kinotower.test')], ['name' => 'Administrator', 'password' => $password]);
 }
}
