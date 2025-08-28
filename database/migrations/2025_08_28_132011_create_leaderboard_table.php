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
        Schema::create('leaderboard', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('points');
            $table->enum('rank', ['Bronze', 'Silver', 'Gold', 'Platinum']);
            $table->integer('position')->nullable(); // ranking position
            $table->timestamp('last_update')->useCurrent();
            $table->timestamps();

            // Index for better performance on leaderboard queries
            $table->index(['points', 'rank']);
            $table->unique('user_id'); // each user appears only once
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaderboard');
    }
};
