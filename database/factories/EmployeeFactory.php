<?php

// Declares this file belongs to the Database\Factories namespace
// Laravel automatically discovers factories in this namespace
namespace Database\Factories;

// Imports the Employee model that this factory generates fake data for
use App\Models\Employee;

// Imports Laravel's base Factory class which provides all fake data generation logic
use Illuminate\Database\Eloquent\Factories\Factory;

// Imports the Education model — needed to assign a random existing education_id
use App\Models\Education;

/**
 * EmployeeFactory
 * Generates fake Employee records for database seeding and automated testing.
 * Linked to the Employee model via the @extends type hint.
 *
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     * Returns an array of column => fake value pairs used to populate
     * the 'employees' table with realistic dummy data.
     *
     * Called via: Employee::factory()->create()
     *          or Employee::factory()->count(50)->create()
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Generates a fake full name (first + last)
            // e.g. "John Smith", "Ana Kovačević"
            'name' => fake()->name(),

            // Generates a random integer between 0 and 100
            // represents the employee's skill score percentage
            'skill' => fake()->numberBetween(0, 100),

            // Generates up to 500 characters of real, readable English text
            // (not Lorem Ipsum — uses actual text corpus for realism)
            'bio' => fake()->realText(500),

            // Picks a random existing Education record from the DB and uses its ID
            // as the foreign key — ensures referential integrity (no orphan records)
            // Requires at least one Education record to exist before running this factory
            'education_id' => Education::inRandomOrder()->first()->id,
        ];
    }
}
