<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Renames the existing Laravel queue table 'jobs' if present, then creates the job board 'jobs' table.
     *
     * @return void
     */
    public function up(): void
    {
        // Safely rename Laravel's core queue 'jobs' table to prevent collision
        if (Schema::hasTable('jobs') && Schema::hasColumn('jobs', 'payload')) {
            Schema::rename('jobs', 'queue_jobs');
        }

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('company');
            $table->string('location')->nullable();
            $table->string('employment_type');
            $table->string('job_type');
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->date('application_deadline')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
