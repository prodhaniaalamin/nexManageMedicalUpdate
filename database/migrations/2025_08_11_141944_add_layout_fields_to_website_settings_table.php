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
        Schema::table('website_settings', function (Blueprint $table) {
            $table->integer('max_width')->default(100)->after('accent_color');
            $table->enum('container_type', ['fluid', 'fixed', 'boxed'])->default('fluid')->after('max_width');
            $table->integer('content_padding')->default(20)->after('container_type');
            $table->integer('section_spacing')->default(60)->after('content_padding');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->dropColumn(['max_width', 'container_type', 'content_padding', 'section_spacing']);
        });
    }
};
