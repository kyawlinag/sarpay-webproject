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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete(); // Category နဲ့ ချိတ်ဆက်ရန်
            $table->string('title');
            $table->text('body');
            $table->string('feature_image')->nullable();
            $table->json('image_gallery')->nullable(); // ပုံအများကြီးကို Array/JSON အနေနဲ့ သိမ်းရန်
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
