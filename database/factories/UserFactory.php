<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'namaPengguna' => fake()->unique()->userName(),
            'kredensialHash' => static::$password ??= Hash::make('password'),
            'role' => 'Pelanggan',
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the user is an Admin.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'Admin',
        ]);
    }

    /**
     * Indicate that the user is an Owner.
     */
    public function owner(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'Owner',
        ]);
    }

    /**
     * Indicate that the user is a Pelanggan.
     */
    public function pelanggan(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'Pelanggan',
        ]);
    }
}
