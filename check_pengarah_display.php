<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== CHECKING PENGARAH DATA ===\n\n";

// Get all active keahlian
$activeKeahlian = \App\Models\Keahlian::whereNotNull('tarikh_lantikan')->get();
echo "Total active keahlian: " . $activeKeahlian->count() . "\n\n";

echo "All Active Records:\n";
foreach ($activeKeahlian as $k) {
    echo "ID: {$k->id} | Nama: {$k->nama} | Jawatan: {$k->jawatan} | Lantikan: {$k->tarikh_lantikan}\n";
}

echo "\n=== COUNTS BY QUERY ===\n";
echo "Pengarah (exact match): " . \App\Models\Keahlian::whereNotNull('tarikh_lantikan')->where('jawatan', 'Pengarah')->count() . "\n";
echo "Ketua/Pengarah: " . \App\Models\Keahlian::whereNotNull('tarikh_lantikan')->where('jawatan', 'Ketua/Pengarah')->count() . "\n";
echo "Combined (whereIn): " . \App\Models\Keahlian::whereNotNull('tarikh_lantikan')->whereIn('jawatan', ['Pengarah', 'Ketua/Pengarah'])->count() . "\n";

echo "\n=== KEAHLIAN BREAKDOWN (From Controller Logic) ===\n";
$requiredJawatan = [
    'Pengarah' => 1,
    'Timbalan Pengarah' => 1,
    'Felo Bersekutu' => 4
];

$activeMembers = \App\Models\Keahlian::whereNotNull('tarikh_lantikan');
$pengarah = $activeMembers->whereIn('jawatan', ['Pengarah', 'Ketua/Pengarah'])->count();
$feloBersekutu = \App\Models\Keahlian::whereNotNull('tarikh_lantikan')->where('jawatan', 'Felo Bersekutu')->count();
$mainTotal = $pengarah + $feloBersekutu;

echo "Main Total Calculation:\n";
echo "  Pengarah (using whereIn): {$pengarah}\n";
echo "  Felo Bersekutu: {$feloBersekutu}\n";
echo "  Main Total (Pengarah + Felo): {$mainTotal}\n";
echo "  Required: 5\n";
echo "  Display: {$mainTotal}/5\n";

echo "\n=== BREAKDOWN BY JAWATAN ===\n";
foreach ($requiredJawatan as $jawatan => $required) {
    if ($jawatan === 'Ketua/Pengarah') {
        $current = \App\Models\Keahlian::whereNotNull('tarikh_lantikan')
            ->whereIn('jawatan', ['Pengarah', 'Ketua/Pengarah'])
            ->count();
    } else {
        $current = \App\Models\Keahlian::whereNotNull('tarikh_lantikan')
            ->where('jawatan', $jawatan)
            ->count();
    }
    
    echo "{$jawatan}: {$current}/{$required}\n";
}
