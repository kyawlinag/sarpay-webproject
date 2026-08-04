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
        Schema::create('swaeson_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body');
            $table->string('pdf')->nullable(); // PDF file လမ်းကြောင်း သိမ်းရန်
            $table->string('image')->nullable(); // ရုပ်ပုံလမ်းကြောင်း သိမ်းရန်
            $table->timestamp('created_date')->useCurrent(); // Created Date Input အတွက်
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('swaeson_posts');
    }
};
