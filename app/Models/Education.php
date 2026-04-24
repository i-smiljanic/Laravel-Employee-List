<?php
// Declares this file belongs to the App\Models namespace
namespace App\Models;

// Imports the HasFactory trait — enables model factory support for testing/seeding
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Imports Laravel's base Eloquent Model class
use Illuminate\Database\Eloquent\Model;

/**
 * Education Model
 * Represents the 'educations' database table.
 * Each Education record can be linked to many Employees.
 */
class Education extends Model
{
    /**
     * HasFactory allows generating fake Education records
     * using EducationFactory (found in Database\Factories\EducationFactory)
     * Useful for database seeding and automated testing.
     *
     * @use HasFactory<\Database\Factories\EducationFactory>
     */
    use HasFactory;

    /**
     * Mass-assignable fields.
     * Only these columns can be set via Employee::create() or fill().
     * This protects against mass-assignment vulnerabilities.
     *
     * - 'name'        : The name/title of the education (e.g. "Bachelor's Degree")
     * - 'location'    : Where the institution is located
     * - 'description' : A short description of the education level/program
     */
    protected $fillable = ['name', 'location', 'description'];

    /**
     * ONE-TO-MANY Relationship: Education → Employees
     *
     * One education record can belong to MANY employees.
     * Laravel will automatically look for 'education_id' as the foreign key
     * on the 'employees' table.
     *
     * Usage example:
     *   $education->employees  → returns a Collection of all Employee records
     *                            that have this education_id
     */
    public function employees() {
        return $this->hasMany(Employee::class);
    }
}