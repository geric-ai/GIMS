<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Keahlian;

echo "All Keahlian records:\n";
echo "===================\n";
$all = Keahlian::all();
echo "Total records: " . $all->count() . "\n\n";

foreach ($all as $member) {
    echo "ID: " . $member->id . "\n";
    echo "Nama: " . $member->nama . "\n";
    echo "Jawatan: " . $member->jawatan . "\n";
    echo "Tarikh Lantikan: " . ($member->tarikh_lantikan ?? 'NULL') . "\n";
    echo "---\n";
}

echo "\nActive members (with tarikh_lantikan):\n";
echo "=====================================\n";
$active = Keahlian::active()->get();
echo "Total active: " . $active->count() . "\n\n";

$pengarah = $active->where('jawatan', 'Pengarah')->count();
$feloBersekutu = $active->where('jawatan', 'Felo Bersekutu')->count();

echo "Pengarah: $pengarah\n";
echo "Felo Bersekutu: $feloBersekutu\n";
echo "Total (Pengarah + Felo Bersekutu): " . ($pengarah + $feloBersekutu) . "\n";
