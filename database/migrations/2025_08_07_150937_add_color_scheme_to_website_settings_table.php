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
            $table->string('primary_color', 7)->nullable()->after('theme_color');
            $table->string('secondary_color', 7)->nullable()->after('primary_color');
            $table->string('light_color', 7)->nullable()->after('secondary_color');
            $table->string('dark_color', 7)->nullable()->after('light_color');
            $table->string('accent_color', 7)->nullable()->after('dark_color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->dropColumn(['primary_color', 'secondary_color', 'light_color', 'dark_color', 'accent_color']);
        });
    }
};
