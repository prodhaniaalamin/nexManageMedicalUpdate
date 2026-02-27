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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            
            // Product page info fields
            $table->string('page_header')->nullable();
            $table->string('page_title')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_meta_description')->nullable();
            
            // Category field
            $table->foreignId('product_category_id')->constrained('product_categories')->onDelete('cascade');
            
            // Thumbnail fields (for product page)
            $table->string('image'); // Main image
            $table->string('h3title'); // H3 title for thumbnail
            $table->string('ptitle'); // P title for thumbnail
            
            // Product detail page fields
            $table->json('small_thumb_image'); // Multiple images (3-4 images)
            $table->string('h1title'); // H1 title for detail page
            $table->decimal('price', 10, 2); // Price
            $table->text('service_detail'); // Service details
            $table->string('phone')->nullable(); // Phone number
            $table->string('email')->nullable(); // Email
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
