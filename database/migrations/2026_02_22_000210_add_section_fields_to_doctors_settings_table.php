<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors_settings', function (Blueprint $table) {
            $table->string('section_heading')->nullable()->after('page_description');
            $table->string('section_title')->nullable()->after('section_heading');
        });
    }

    public function down(): void
    {
        Schema::table('doctors_settings', function (Blueprint $table) {
            $table->dropColumn(['section_heading', 'section_title']);
        });
    }
};

