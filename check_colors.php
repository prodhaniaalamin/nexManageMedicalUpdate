<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$settings = \App\Models\WebsiteSetting::first();

if ($settings) {
    echo "Colors found in database:\n";
    echo "Primary Color: " . ($settings->primary_color ?? 'null') . "\n";
    echo "Secondary Color: " . ($settings->secondary_color ?? 'null') . "\n";
    echo "Light Color: " . ($settings->light_color ?? 'null') . "\n";
    echo "Dark Color: " . ($settings->dark_color ?? 'null') . "\n";
    echo "Accent Color: " . ($settings->accent_color ?? 'null') . "\n";
} else {
    echo "No settings found in database\n";
}