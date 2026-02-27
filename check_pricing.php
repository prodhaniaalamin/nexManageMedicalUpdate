<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Pricing;

$pricings = Pricing::where('category', 'pricing')->get(['id', 'h3_title', 'description_list']);

foreach ($pricings as $pricing) {
    echo "ID: {$pricing->id}\n";
    echo "Title: {$pricing->h3_title}\n";
    echo "Description List: ";
    var_dump($pricing->description_list);
    echo "Is Array: " . (is_array($pricing->description_list) ? 'Yes' : 'No') . "\n";
    echo "Raw Data: " . json_encode($pricing->description_list) . "\n";
    echo "---\n";
}