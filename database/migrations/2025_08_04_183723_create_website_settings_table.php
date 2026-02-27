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
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            
            // Logo & Favicon
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            
            // 404 Page Photo
            $table->string('error_404_image')->nullable();
            
            // Banner
            $table->string('banner_image')->nullable();
            
            // Home Page Setup (SEO)
            $table->string('seo_title')->nullable();
            $table->text('seo_meta_description')->nullable();
            
            // Top Bar & Social Media
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->json('social_media_links')->nullable(); // JSON for dynamic social links
            
            // Footer
            $table->text('footer_about')->nullable();
            $table->text('footer_address')->nullable();
            $table->string('footer_phone')->nullable();
            $table->string('footer_email')->nullable();
            $table->text('footer_copyright')->nullable();
            
            // Map
            $table->text('map_embed_code')->nullable();
            
            // Cookie Consent
            $table->boolean('cookie_consent_enabled')->default(false);
            $table->text('cookie_consent_message')->nullable();
            $table->string('cookie_consent_button_text')->nullable();
            
            // Google Settings
            $table->string('google_analytics_id')->nullable();
            $table->string('google_tag_manager_id')->nullable();
            $table->string('google_recaptcha_site_key')->nullable();
            $table->string('google_recaptcha_secret_key')->nullable();
            
            // Tawk Live Chat
            $table->text('tawk_chat_code')->nullable();
            $table->boolean('tawk_chat_enable')->default(false);
            
            // Other Settings
            $table->boolean('preloader_enabled')->default(false);
            $table->string('preloader_image')->nullable();
            $table->enum('layout_direction', ['ltr', 'rtl'])->default('ltr');
            $table->string('theme_color')->default('#4f46e5');
            $table->string('currency_symbol')->default('$');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_settings');
    }
};
