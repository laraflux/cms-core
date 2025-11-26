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
        Schema::create('theme_contents', function (Blueprint $table) {
            $table->id();
            $table->string('section_key')->nullable();
            $table->longText('section_content')->nullable();
            $table->integer('theme_id')->default(0);
            $table->boolean('is_repeated')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theme_contents');
    }
};
