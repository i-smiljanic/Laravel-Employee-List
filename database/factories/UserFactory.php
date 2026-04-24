<?php

// Declares this file belongs to the Database\Factories namespace
namespace Database\Factories;

// Imports the User model that this factory generates fake data for
use App\Models\User;

// Imports Laravel's base Factory class
use Illuminate\Database\Eloquent\Factories\Factory;

// Imports Laravel's Hash facade — used to bcrypt-hash the fake password
use Illuminate\Support\Facades\Hash;

// Imports Laravel's Str helper — used to generate a random remember_token string
use Illuminate\Support\Str;

/**
 * UserFactory
 * Generates fake User records for database seeding and automated testing.
 * Linked to the User model via the @extends type hint.
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Stores the hashed password as a static class-level variable.
     * Static means it is shared across ALL instances of UserFactory
     * in a single request/test run — the password is only hashed ONCE,
     * improving performance when creating many users.
     *
     * The ?string type hint means it can be null (unset) initially.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     * Returns an array of column => fake value pairs for the 'users' table.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Generates a fake full name
            // e.g. "Jane Doe"
            'name' => fake()->name(),

            // Generates a unique, safe fake email address
            // unique() ensures no two generated users share the same email
            // safeEmail() uses example.com/example.net — safe for testing, won't hit real inboxes
            // e.g. "jane.doe@example.com"
            'email' => fake()->unique()->safeEmail(),

            // Sets email_verified_at to the current timestamp
            // meaning all factory-generated users are pre-verified by default
            // Use ->unverified() method below to override this behavior
            'email_verified_at' => now(),

            // Hashes the string 'password' using bcrypt via Hash::make()
            // The ??= operator means: if $password is null, hash it and store it;
            // otherwise reuse the already-hashed value (avoids repeated bcrypt calls)
            // All factory users share the same plain-text password: 'password'
            'password' => static::$password ??= Hash::make('password'),

            // Generates a random 10-character alphanumeric string for the remember_token
            // This token is used by Laravel's "remember me" login feature
            // e.g. "aB3xKd92Lp"
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * State modifier: creates a user with an UNVERIFIED email.
     * Overrides 'email_verified_at' to null for this specific factory call.
     *
     * Usage: User::factory()->unverified()->create()
     *
     * The state() method accepts a closure that receives the current attributes
     * array and returns only the fields you want to override.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null, // null = email has NOT been verified
        ]);
    }
}