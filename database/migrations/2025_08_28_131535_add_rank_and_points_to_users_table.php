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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('rank', ['Bronze', 'Silver', 'Gold', 'Platinum'])->default('Bronze');
            $table->integer('points')->default(0);
            $table->string('avatar')->nullable();
            $table->enum('role', ['user', 'admin', 'umkm'])->default('user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['rank', 'points', 'avatar', 'role']);
        });
    }
};
