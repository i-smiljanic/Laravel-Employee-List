<?php

// Declares this file belongs to the Database\Factories namespace
// Laravel automatically discovers factories in this namespace
namespace Database\Factories;

// Imports the Education model that this factory generates fake data for
use App\Models\Education;

// Imports Laravel's base Factory class which provides all fake data generation logic
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * EducationFactory
 * Generates fake Education records for database seeding and automated testing.
 * Linked to the Education model via the @extends type hint.
 *
 * @extends Factory<Education>
 */
class EducationFactory extends Factory
{
    /**
     * Define the model's default state.
     * This method returns an array of column => fake value pairs.
     * Laravel uses this to populate the 'educations' table with realistic dummy data.
     *
     * Called via: Education::factory()->create()
     *          or Education::factory()->count(10)->create()
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Generates a fake company name as the education institution name
            // e.g. "Howell, Gutkowski and Bernhard"
            'name' => fake()->company(),

            // Generates a fake city name as the institution location
            // e.g. "New York", "Berlin", "Zagreb"
            'location' => fake()->city(),

            // Generates 10 sentences of fake Lorem Ipsum-style paragraph text
            // as the education description (good for filling bio/description fields)
            'description' => fake()->paragraph(10),
        ];
    }
}