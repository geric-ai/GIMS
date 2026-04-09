<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\GeranType;

$count = GeranType::count();
echo "Total geran types: " . $count . "\n\n";

if ($count > 0) {
    foreach (GeranType::all() as $geran) {
        echo "ID: " . $geran->id . "\n";
        echo "Name: " . $geran->name . "\n";
        echo "Slug: " . $geran->slug . "\n";
        echo "Active: " . ($geran->is_active ? 'Yes' : 'No') . "\n";
        echo "Category: " . $geran->category . "\n";
        echo "---\n";
    }
} else {
    echo "No geran types found. Running seeder...\n";
    Artisan::call('db:seed', ['--class' => 'GeranTypeSeeder']);
    echo "Seeder completed.\n";
}
