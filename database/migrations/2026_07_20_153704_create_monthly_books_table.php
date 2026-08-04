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
        Schema::create('monthly_books', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('author');
            $table->decimal('price', 10, 2)->nullable();
            $table->text('reference')->nullable();
            $table->string('image')->nullable(); // Image file path
            $table->date('created_date');        // Custom Created Date
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_books');
    }
};
