<?php

// Declares this file belongs to the App\Models namespace
namespace App\Models;

// MustVerifyEmail interface is commented out — uncomment it if you want
// to force users to verify their email before accessing the app
// use Illuminate\Contracts\Auth\MustVerifyEmail;

// Imports the UserFactory explicitly for type-hinting in the @use annotation
use Database\Factories\UserFactory;

// Imports the HasFactory trait for test/seed data generation
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Authenticatable is Laravel's base User class — provides login, session,
// auth guards, and password hashing support out of the box
use Illuminate\Foundation\Auth\User as Authenticatable;

// Notifiable trait enables sending notifications (email, SMS, Slack, etc.)
// to this user via Laravel's notification system
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 * Represents the 'users' database table.
 * Extends Authenticatable instead of plain Model because
 * this class handles login, sessions, and authentication.
 */
class User extends Authenticatable
{
    /**
     * Applies two traits:
     * - HasFactory   : enables User::factory()->create() for seeding/testing
     * - Notifiable   : enables $user->notify(new SomeNotification()) calls
     *
     * @use HasFactory<UserFactory>
     */
    use HasFactory, Notifiable;

    /**
     * Mass-assignable fields.
     * Only these columns can be set via User::create() or ->fill().
     * Protects against mass-assignment vulnerabilities.
     *
     * - 'name'     : The user's display name
     * - 'email'    : The user's email address (used for login)
     * - 'password' : The user's password (automatically hashed via casts below)
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Fields hidden from serialization (e.g. when returning User as JSON).
     * This prevents sensitive data from leaking in API responses.
     *
     * - 'password'       : Never expose the hashed password in responses
     * - 'remember_token' : Session token used for "remember me" login — keep private
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting — automatically transforms column values
     * when getting or setting them on the model.
     *
     * - 'email_verified_at' => 'datetime' : Converts the raw DB timestamp string
     *                                       into a Carbon datetime object automatically
     *
     * - 'password' => 'hashed'            : Automatically bcrypt-hashes the password
     *                                       when it is set, so you never store plain text
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }
}