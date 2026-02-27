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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            // Blog Page Info fields
            $table->string('page_header')->nullable();
            $table->string('page_title')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_meta_description')->nullable();
            
            // Category field
            $table->string('category')->nullable();
            
            // Create Blog fields
            $table->string('image')->nullable();
            $table->date('date');
            $table->string('user')->default('Admin');
            $table->integer('comment')->default(0);
            $table->string('h3title'); // for thumbnail
            $table->string('h1title'); // for detail page
            $table->text('description');
            
            // Additional fields
            $table->string('slug')->unique();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
