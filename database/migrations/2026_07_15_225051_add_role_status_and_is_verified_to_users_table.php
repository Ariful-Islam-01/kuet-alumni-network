<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to add role, status, and is_verified fields to the users table.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add role enum column: allowed values are student, alumni, admin; default is student
            $table->enum('role', ['student', 'alumni', 'admin'])->default('student');

            // Add status enum column: allowed values are active, inactive; default is active
            $table->enum('status', ['active', 'inactive'])->default('active');

            // Add is_verified boolean column: defaults to false (unverified)
            $table->boolean('is_verified')->default(false);
        });
    }

    /**
     * Reverse the migrations to drop role, status, and is_verified fields from the users table.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop columns added in the up method
            $table->dropColumn(['role', 'status', 'is_verified']);
        });
    }
};
