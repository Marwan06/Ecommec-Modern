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
        if (!Schema::hasTable('offers')) {
            Schema::create('offers', function (Blueprint $table) {
                $table->id();

                $table->foreignId('product_id')->constrained()->onDelete('cascade');

                $table->decimal('discount', 5, 2); // نسبة الخصم

                $table->decimal('old_price', 10, 2)->nullable();
                $table->decimal('new_price', 10, 2)->nullable();

                $table->date('start_date');
                $table->date('end_date');

                $table->enum('status', ['active', 'inactive', 'expired'])->default('active');

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};