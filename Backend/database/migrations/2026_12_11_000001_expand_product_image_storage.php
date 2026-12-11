<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->longText('img')->change();
        });
    }

    public function down(): void
    {
        // Keep the wider column to avoid truncating existing external image URLs.
    }
};
