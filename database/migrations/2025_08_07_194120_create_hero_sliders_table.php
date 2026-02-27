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
        Schema::create('hero_sliders', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['static', 'video'])->default('static');
            $table->boolean('is_active')->default(false);
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('button_text_1')->nullable();
            $table->string('button_text_2')->nullable();
            $table->string('button_url_1')->nullable();
            $table->string('button_url_2')->nullable();
            $table->string('image_path')->nullable();
            $table->string('video_path')->nullable();
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_sliders');
    }
};
