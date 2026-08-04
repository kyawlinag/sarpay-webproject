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
        Schema::create('shwethway_journals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->text('reference')->nullable();
            $table->string('image')->nullable(); // ဂျာနယ်မျက်နှာဖုံးပုံ
            $table->string('pdf')->nullable();   // ဂျာနယ် PDF ဖိုင်လမ်းကြောင်း
            $table->date('created_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shwethway_journals');
    }
};
