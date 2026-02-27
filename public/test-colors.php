<?php
// Simple test page to check database colors
require '../vendor/autoload.php';

$app = require_once '../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$settings = \App\Models\WebsiteSetting::first();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Color Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .color-box { 
            width: 100px; 
            height: 100px; 
            margin: 10px; 
            display: inline-block; 
            border: 1px solid #ccc;
            text-align: center;
            line-height: 100px;
            color: white;
            font-weight: bold;
        }
        .info { margin: 20px 0; }
    </style>
</head>
<body>
    <h1>Database Color Test</h1>
    
    <div class="info">
        <h3>Raw Database Values:</h3>
        <p>Primary Color: <?= $settings->primary_color ?? 'null' ?></p>
        <p>Secondary Color: <?= $settings->secondary_color ?? 'null' ?></p>
        <p>Light Color: <?= $settings->light_color ?? 'null' ?></p>
        <p>Dark Color: <?= $settings->dark_color ?? 'null' ?></p>
        <p>Accent Color: <?= $settings->accent_color ?? 'null' ?></p>
    </div>
    
    <div class="info">
        <h3>Color Preview:</h3>
        <?php if ($settings->primary_color): ?>
            <div class="color-box" style="background-color: <?= $settings->primary_color ?>">Primary</div>
        <?php endif; ?>
        
        <?php if ($settings->secondary_color): ?>
            <div class="color-box" style="background-color: <?= $settings->secondary_color ?>">Secondary</div>
        <?php endif; ?>
        
        <?php if ($settings->light_color): ?>
            <div class="color-box" style="background-color: <?= $settings->light_color ?>; color: black;">Light</div>
        <?php endif; ?>
        
        <?php if ($settings->dark_color): ?>
            <div class="color-box" style="background-color: <?= $settings->dark_color ?>">Dark</div>
        <?php endif; ?>
        
        <?php if ($settings->accent_color): ?>
            <div class="color-box" style="background-color: <?= $settings->accent_color ?>">Accent</div>
        <?php endif; ?>
    </div>
    
    <div class="info">
        <p><strong>Time:</strong> <?= date('Y-m-d H:i:s') ?></p>
        <p><a href="/">Back to Main Site</a></p>
    </div>
</body>
</html>