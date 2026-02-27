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
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('image')->nullable()->change();
            $table->string('user')->nullable()->change();
            $table->integer('comment')->nullable()->change();
            $table->string('h3title')->nullable()->change();
            $table->string('h1title')->nullable()->change();
            $table->text('description')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('image')->nullable(false)->change();
            $table->string('user')->nullable(false)->change();
            $table->integer('comment')->nullable(false)->change();
            $table->string('h3title')->nullable(false)->change();
            $table->string('h1title')->nullable(false)->change();
            $table->text('description')->nullable(false)->change();
        });
    }
};
