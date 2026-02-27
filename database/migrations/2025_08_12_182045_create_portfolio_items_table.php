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
        Schema::create('portfolio_items', function (Blueprint $table) {
            $table->id();
            $table->string('h2_heading');
            $table->text('description');
            $table->string('thumbnail_img')->nullable();
            $table->string('icon')->nullable();
            $table->date('date');
            $table->string('client');
            $table->string('website')->nullable();
            $table->string('location');
            $table->foreignId('category_id')->nullable()->constrained('portfolio_categories')->onDelete('set null');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_items');
    }
};
