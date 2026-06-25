<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $blueprint->string('title');
            $blueprint->text('description');
            $blueprint->string('venue');
            $blueprint->dateTime('event_date');
            $blueprint->dateTime('registration_deadline');
            $blueprint->integer('capacity');
            $blueprint->string('status');
            $blueprint->string('banner_image')->nullable();
            $blueprint->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
