<?php
// Simple test to verify date filter is working

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Test the GeranPenyelidikan controller with dates
$request = \Illuminate\Http\Request::create(
    '/admin/geranpenyelidikan/data?start_date=2025-01-01&end_date=2025-01-31',
    'GET'
);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

try {
    $response = $kernel->handle($request);
    echo "Response Status: " . $response->status() . "\n";
    
    // Decode the response
    $content = $response->getContent();
    $data = json_decode($content, true);
    
    if ($data) {
        echo "Records returned: " . count($data['data']) . "\n";
        echo "Total records: " . $data['recordsTotal'] . "\n";
        echo "First 50 chars: " . substr($content, 0, 50) . "...\n";
    } else {
        echo "Response (raw): " . substr($content, 0, 200) . "\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
