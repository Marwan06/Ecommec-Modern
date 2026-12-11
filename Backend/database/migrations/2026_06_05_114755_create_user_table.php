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
        // تم نقل الشرط هنا لكي يفهمه لاراول ويتخطى الجدول لو كان موجوداً مسبقاً
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('img');

                $table->enum('role', [
                    'owner',
                    'admin',
                    'editor'
                ])->default('editor');

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users'); // تم تصحيحها من user إلى users للتناسق
    }
};