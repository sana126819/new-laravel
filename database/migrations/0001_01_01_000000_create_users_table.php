<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
     * up() runs when you do: php artisan migrate
     * Creates the tables in your database
     */
    public function up(): void
    {
        // Creates 'users' table
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // primary key, auto increment, unique number for each user

            $table->string('name');
            // user full name, max 255 chars by default

            $table->string('email')->unique();
            // email address, no duplicates allowed in this column

            $table->timestamp('email_verified_at')->nullable();
            // stores when user verified email
            // nullable = can be empty (null) until they verify

            $table->string('password', 255);
            // stores hashed password, never plain text
            // 255 = max character length

            $table->string('phone', 20)->nullable();
            // phone number, optional field
            // nullable = user doesn't have to provide it

            $table->enum('gender', ['male', 'female', 'others']);
            // only accepts exactly these three values
            // anything else will throw error

            $table->timestamps();
            // creates TWO columns automatically:
            // created_at = when row was created
            // updated_at = when row was last changed
        });

        // Creates 'password_reset_tokens' table
        // Used when user clicks "forgot password"
        // Stores temporary token sent to their email
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            // email is the primary key here (not id)
            // links to which user wants to reset password

            $table->string('token');
            // random temporary token sent to user email
            // user must provide this token to reset password

            $table->timestamp('created_at')->nullable();
            // when this reset request was made
            // tokens expire after certain time
        });

        // Creates 'sessions' table
        // Tracks who is currently logged in
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            // unique session id for each login

            $table->foreignId('user_id')->nullable()->index();
            // which user this session belongs to
            // nullable = allows guests who are not logged in
            // index = makes searching faster

            $table->string('ip_address', 45)->nullable();
            // stores user ip address
            // 45 chars supports both IPv4 and IPv6

            $table->text('user_agent')->nullable();
            // stores browser information
            // example: Chrome on Windows

            $table->longText('payload');
            // stores all session data
            // encrypted by Laravel

            $table->integer('last_activity')->index();
            // unix timestamp of last action
            // used to expire old sessions
        });
    }

    /*
     * down() runs when you do: php artisan migrate:rollback
     * Deletes the tables - reverses what up() did
     * Order matters - delete in reverse order of creation
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};