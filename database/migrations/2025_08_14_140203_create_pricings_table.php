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
        Schema::create('pricings', function (Blueprint $table) {
            $table->id();
            $table->string('h3_title'); // Basic, Standard, Premium
            $table->string('p_title')->nullable(); // Best for small teams
            $table->decimal('monthly_price', 10, 2);
            $table->decimal('yearly_price', 10, 2)->nullable();
            $table->integer('offer_percentage')->nullable(); // 20% OFF
            $table->json('description_list')->nullable(); // Array of descriptions
            $table->boolean('is_most_popular')->default(false);
            $table->string('category')->default('pricing'); // For page info
            $table->text('page_header')->nullable(); // For page info
            $table->string('page_title')->nullable(); // For page info
            $table->string('seo_title')->nullable(); // For page info
            $table->text('seo_meta_description')->nullable(); // For page info
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricings');
    }
};
