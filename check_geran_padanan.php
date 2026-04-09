<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== CHECKING GERAN PADANAN WITH LULUS STATUS ===\n\n";

$data = DB::table('geran_padanan')
    ->where('status_permohonan', 'Lulus')
    ->get(['id', 'institusi_terlibat', 'status_permohonan']);

foreach($data as $row) {
    echo "ID: {$row->id}\n";
    echo "Institusi: {$row->institusi_terlibat}\n";
    echo "Status: {$row->status_permohonan}\n";
    echo "---\n";
}

echo "\nTotal Lulus: " . count($data) . "\n\n";

// Check if any are filtered out by Malaysian keywords
$malaysianKeywords = [
    'malaysia', 'kementerian', 'kerajaan', 'universiti', 'mosti', 'moe', 'uitm', 'usm', 'um', 'ukm', 'upm',
    'johor', 'kedah', 'kelantan', 'melaka', 'negeri sembilan', 'pahang', 'perak', 'perlis', 'pulau pinang',
    'penang', 'sabah', 'sarawak', 'selangor', 'terengganu', 'wilayah persekutuan', 'kuala lumpur', 'labuan', 'putrajaya',
    'umt', 'uthm', 'unimas', 'upsi', 'unimap', 'usim', 'upnm', 'utem', 'ums'
];

echo "=== CHECKING FOR NON-MALAYSIAN INSTITUTIONS ===\n\n";

foreach($data as $row) {
    $isMalaysian = false;
    $institusi = strtolower($row->institusi_terlibat ?? '');
    
    foreach($malaysianKeywords as $keyword) {
        if (stripos($institusi, $keyword) !== false) {
            $isMalaysian = true;
            echo "ID {$row->id}: MALAYSIAN (matched: {$keyword})\n";
            echo "  Institusi: {$row->institusi_terlibat}\n";
            break;
        }
    }
    
    if (!$isMalaysian) {
        echo "ID {$row->id}: INTERNATIONAL ✓\n";
        echo "  Institusi: {$row->institusi_terlibat}\n";
    }
    echo "---\n";
}
