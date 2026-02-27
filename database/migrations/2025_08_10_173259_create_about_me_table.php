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
        Schema::create('about_me', function (Blueprint $table) {
            $table->id();
            
            // About Me Info fields (Tab 1)
            $table->string('page_header')->nullable();
            $table->text('page_description')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_meta_description')->nullable();
            
            // About Me fields (Tab 2)
            $table->string('head_title')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            
            // Education heading (Tab 3)
            $table->string('education_heading')->nullable();
            
            // Experience heading (Tab 4)
            $table->string('experience_heading')->nullable();
            
            // My Skill heading (Tab 5)
            $table->string('skill_heading')->nullable();
            
            // Awards heading (Tab 6)
            $table->string('awards_heading')->nullable();
            
            // JSON fields for dynamic data
            $table->json('educations')->nullable();
            $table->json('experiences')->nullable();
            $table->json('skills')->nullable();
            $table->json('awards')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_me');
    }
};
