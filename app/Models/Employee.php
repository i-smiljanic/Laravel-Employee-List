<?php

// Declares this file belongs to the App\Models namespace
namespace App\Models;

// Imports the HasFactory trait — enables model factory support for testing/seeding
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Imports Laravel's base Eloquent Model class
use Illuminate\Database\Eloquent\Model;

/**
 * Employee Model
 * Represents the 'employees' database table.
 * Each Employee belongs to one Education record.
 */
class Employee extends Model
{
    /**
     * Mass-assignable fields.
     * Only these columns can be set via Employee::create() or ->fill().
     * This protects against mass-assignment vulnerabilities.
     *
     * - 'name'         : Full name of the employee
     * - 'skill'        : Skill score (integer 0–100, as validated in the controller)
     * - 'bio'          : Short biography of the employee (20–1000 chars)
     * - 'education_id' : Foreign key linking to the 'educations' table
     */
    protected $fillable = ['name', 'skill', 'bio', 'education_id'];

    /**
     * HasFactory allows generating fake Employee records
     * using EmployeeFactory (found in Database\Factories\EmployeeFactory)
     * Useful for database seeding and automated testing.
     *
     * @use HasFactory<\Database\Factories\EmployeeFactory>
     */
    use HasFactory;

    /**
     * MANY-TO-ONE Relationship: Employee → Education
     *
     * Each employee belongs to ONE education record.
     * Laravel automatically uses 'education_id' as the foreign key
     * on the 'employees' table to find the matching Education.
     *
     * Usage examples:
     *   $employee->education        → returns the related Education model instance
     *   $employee->education->name  → returns the education name (e.g. "Bachelor's Degree")
     *
     * This is the inverse of Education::hasMany(Employee::class)
     */
    public function education() {
        return $this->belongsTo(Education::class);
    }
}