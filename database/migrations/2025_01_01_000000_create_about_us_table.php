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
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();
            
            // About Us Info fields
            $table->string('page_header')->nullable();
            $table->text('page_description')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_meta_description')->nullable();
            
            // About Company fields
            $table->string('company_title')->nullable();
            $table->text('company_description')->nullable();
            $table->string('company_image')->nullable();
            
            // JSON fields for dynamic data
            $table->json('about_cards')->nullable();
            $table->json('achievements')->nullable();
            $table->json('teams')->nullable();
            $table->json('journeys')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_us');
    }
};