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
        Schema::create('pyithu_books', function (Blueprint $table) {
            $table->id();
            $table->string('book_name');
            $table->string('author');
            $table->decimal('price', 10, 2); // ဥပမာ - 15000.00
            $table->text('reference')->nullable();
            $table->string('image')->nullable(); // Image path သိမ်းရန်
            $table->date('created_date')->nullable(); // စာအုပ်ဖန်တီးသည့် ရက်စွဲ
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pyithu_books');
    }
};
