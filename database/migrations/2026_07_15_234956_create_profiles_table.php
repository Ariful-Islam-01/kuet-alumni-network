<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to create the profiles table.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            // Primary identifier key
            $table->id();

            // Foreign key to users table with cascade delete strategy
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Profile photo file path or name
            $table->string('profile_photo')->nullable();

            // Phone and contact numbers
            $table->string('phone')->nullable();

            // Educational details (Department, batch, and graduation year)
            $table->string('department')->nullable();
            $table->string('batch')->nullable();
            $table->integer('graduation_year')->nullable();

            // Professional career fields (Company name and current job title)
            $table->string('company')->nullable();
            $table->string('designation')->nullable();

            // Textual autobiography and tags/comma-separated skills
            $table->text('bio')->nullable();
            $table->text('skills')->nullable();

            // Social media links (LinkedIn and GitHub)
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();

            // Geographical street address details
            $table->text('address')->nullable();

            // Timestamps tracking creation and modification events
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations to drop the profiles table.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
