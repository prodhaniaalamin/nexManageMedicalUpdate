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
        Schema::create('site_policies', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['terms_of_service', 'privacy_policy', 'cookie_policy', 'legal_disclaimer'])->unique();
            $table->string('seo_title')->nullable();
            $table->text('seo_meta_description')->nullable();
            $table->string('page_header')->nullable();
            $table->string('page_title')->nullable();
            $table->longText('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_policies');
    }
};
