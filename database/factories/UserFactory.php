<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class UserFactory extends Factory {
    public function definition(): array { return ['fio' => fake()->name(), 'gender_id' => \App\Models\Gender::factory(), 'email' => fake()->unique()->safeEmail(), 'password' => 'password']; }
}
