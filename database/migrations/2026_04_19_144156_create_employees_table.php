<?php

// Imports the base Migration class — all migrations must extend this
use Illuminate\Database\Migrations\Migration;

// Blueprint defines the structure/columns of the table being created
use Illuminate\Database\Schema\Blueprint;

// Schema facade provides the interface to create, modify, or drop tables
use Illuminate\Support\Facades\Schema;

// Returns an anonymous class instance — Laravel 9+ style migration
// No need to give the class a name since it's auto-discovered by filename
return new class extends Migration
{
    /**
     * Run the migration — executes when you run: php artisan migrate
     * Creates the 'employees' table with all its columns and constraints.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {

            // Creates an auto-incrementing UNSIGNED BIGINT primary key column 'id'
            $table->id();

            // Creates two timestamp columns automatically:
            // - 'created_at' : set when a record is first inserted
            // - 'updated_at' : updated automatically on every save/update
            $table->timestamps();

            // Creates a VARCHAR(255) column for the employee's full name
            $table->string('name');

            // Creates an INTEGER column for the employee's skill score (0–100)
            // Matches the validation rule in EmployeeController: integer|min:0|max:100
            $table->integer('skill');

            // Creates a TEXT column for the employee's biography
            // TEXT supports up to 65,535 characters — more than VARCHAR
            // Matches controller validation: min:20|max:1000
            $table->text('bio');

            // Creates an UNSIGNED BIGINT 'education_id' foreign key column
            // constrained() automatically references the 'educations' table's 'id' column
            // onDelete('cascade') means: if an Education record is deleted,
            // ALL related Employee records are automatically deleted too
            $table->foreignId('education_id')->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migration — executes when you run: php artisan migrate:rollback
     * Safely drops the 'employees' table only if it exists,
     * undoing everything the up() method created.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
