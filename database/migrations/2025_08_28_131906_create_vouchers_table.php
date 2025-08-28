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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained('umkm')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->enum('rank_required', ['Bronze', 'Silver', 'Gold', 'Platinum']);
            $table->integer('discount_percentage'); // e.g., 5, 10, 20
            $table->decimal('discount_amount', 10, 2)->nullable(); // fixed amount discount
            $table->decimal('minimum_purchase', 10, 2)->nullable();
            $table->integer('usage_limit')->nullable(); // total usage limit
            $table->date('valid_from');
            $table->date('valid_until');
            $table->boolean('is_active')->default(true);
            $table->string('voucher_code')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
