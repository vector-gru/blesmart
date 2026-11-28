<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function configure(): static
    {
        // is_active is not mass-assignable, so ensure every factory-created
        // user has it set correctly regardless of whether admin() state is used.
        return $this->afterCreating(function (User $user) {
            $user->forceFill(['is_active' => true])->save();
        });
    }

    public function definition(): array
    {
        return [
            'username'       => fake()->unique()->userName(),
            'email'          => fake()->unique()->safeEmail(),
            'password'       => static::$password ??= Hash::make('password'),
            'phone_number'   => fake()->phoneNumber(),
            'first_name'     => fake()->firstName(),
            'last_name'      => fake()->lastName(),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->afterCreating(function ($user) {
            $user->forceFill(['is_admin' => true, 'is_active' => true])->save();
        });
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
