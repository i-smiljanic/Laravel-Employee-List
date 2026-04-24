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
     * Creates the 'education' table with all its columns.
     */
    public function up(): void
    {
        Schema::create('education', function (Blueprint $table) {

            // Creates an auto-incrementing UNSIGNED BIGINT primary key column 'id'
            $table->id();

            // Creates two timestamp columns automatically:
            // - 'created_at' : set when a record is first inserted
            // - 'updated_at' : updated automatically on every save/update
            $table->timestamps();

            // Creates a VARCHAR(255) column for the education institution name
            // e.g. "University of Banja Luka", "Faculty of Engineering"
            $table->string('name');

            // Creates a TEXT column for the full description of the education
            // TEXT supports up to 65,535 characters — suitable for long descriptions
            $table->text('description');

            // Creates a VARCHAR(255) column for the institution's physical location
            // e.g. "Banja Luka", "Sarajevo", "Belgrade"
            $table->string('location');
        });
    }

    /**
     * Reverse the migration — executes when you run: php artisan migrate:rollback
     * Safely drops the 'education' table only if it exists,
     * undoing everything the up() method created.
     */
    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};