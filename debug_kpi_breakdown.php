<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DEBUGGING KPI BREAKDOWN STATUS ===\n\n";

$controller = new \App\Http\Controllers\Admin\KpiEntitaController();
$reflection = new ReflectionClass($controller);
$method = $reflection->getMethod('getKeahlianMetrics');
$method->setAccessible(true);
$result = $method->invoke($controller);

echo "BREAKDOWN DATA:\n";
foreach ($result['breakdown'] as $item) {
    echo "\n";
    echo "Jawatan: {$item['jawatan']}\n";
    echo "Required: {$item['required']}\n";
    echo "Current: {$item['current']}\n";
    echo "Status: {$item['status']}\n";
    echo "Percentage: {$item['percentage']}\n";
    
    // Test the blade logic
    if ($item['jawatan'] !== 'Timbalan Pengarah') {
        $displayJawatan = $item['jawatan'] === 'Ketua/Pengarah' ? 'Pengarah' : $item['jawatan'];
        $statusDisplay = $item['current'] >= $item['required'] ? 'TERCAPAI' : 'BELUM TERCAPAI';
        
        echo "  -> Display Jawatan: {$displayJawatan}\n";
        echo "  -> Status Display: {$statusDisplay}\n";
        echo "  -> Condition Check: {$item['current']} >= {$item['required']} = " . ($item['current'] >= $item['required'] ? 'TRUE' : 'FALSE') . "\n";
    }
    echo "---";
}
