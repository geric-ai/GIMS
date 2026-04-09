<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== Checking Penerbitan Data ===\n\n";

// Get all penerbitan records
$records = DB::table('pelaporan')
    ->where('jenis', 'penerbitan_penulisan')
    ->get(['id', 'title', 'kriteria_penerbitan', 'scopus_wos', 'tarikh_tutup']);

echo "Total penerbitan records: " . $records->count() . "\n\n";

foreach ($records as $record) {
    echo "ID: {$record->id}\n";
    echo "Title: {$record->title}\n";
    echo "Kriteria Penerbitan: " . ($record->kriteria_penerbitan ?? 'NULL') . "\n";
    echo "Scopus/WoS: " . ($record->scopus_wos ?? 'NULL') . "\n";
    echo "Tarikh Tutup: " . ($record->tarikh_tutup ?? 'NULL') . "\n";
    
    // Check if it matches the criteria
    $kriteria = strtolower($record->kriteria_penerbitan ?? '');
    $scopusWos = strtolower($record->scopus_wos ?? '');
    
    $matchesScopus = str_contains($kriteria, 'scopus') || str_contains($scopusWos, 'scopus');
    $matchesWos = str_contains($kriteria, 'wos') || str_contains($kriteria, 'web of science') || str_contains($scopusWos, 'wos') || str_contains($scopusWos, 'web of science');
    
    echo "Matches SCOPUS/WoS: " . ($matchesScopus || $matchesWos ? 'YES' : 'NO') . "\n";
    
    // Check date
    $threeYearsAgo = Carbon::now()->subYears(3);
    $tarikhTutup = $record->tarikh_tutup ? Carbon::parse($record->tarikh_tutup) : null;
    echo "Within 3 years: " . ($tarikhTutup && $tarikhTutup->gte($threeYearsAgo) ? 'YES' : 'NO') . "\n";
    
    echo "---\n\n";
}

// Now test the actual query used in KPI
echo "\n=== Testing KPI Query ===\n";
$threeYearsAgo = Carbon::now()->subYears(3);
echo "Three years ago: " . $threeYearsAgo->toDateString() . "\n\n";

$scopusCount = DB::table('pelaporan')
    ->where('jenis', 'penerbitan_penulisan')
    ->where('tarikh_tutup', '>=', $threeYearsAgo)
    ->where(function($q) {
        $q->where('kriteria_penerbitan', 'like', '%scopus%')
          ->orWhere('kriteria_penerbitan', 'like', '%wos%')
          ->orWhere('kriteria_penerbitan', 'like', '%web of science%')
          ->orWhere('scopus_wos', 'like', '%scopus%')
          ->orWhere('scopus_wos', 'like', '%wos%')
          ->orWhere('scopus_wos', 'like', '%web of science%');
    })
    ->count();

echo "KPI SCOPUS/WoS Count: {$scopusCount}\n";

// Get the records that match
$matchingRecords = DB::table('pelaporan')
    ->where('jenis', 'penerbitan_penulisan')
    ->where('tarikh_tutup', '>=', $threeYearsAgo)
    ->where(function($q) {
        $q->where('kriteria_penerbitan', 'like', '%scopus%')
          ->orWhere('kriteria_penerbitan', 'like', '%wos%')
          ->orWhere('kriteria_penerbitan', 'like', '%web of science%')
          ->orWhere('scopus_wos', 'like', '%scopus%')
          ->orWhere('scopus_wos', 'like', '%wos%')
          ->orWhere('scopus_wos', 'like', '%web of science%');
    })
    ->get(['id', 'title', 'kriteria_penerbitan']);

echo "\nMatching records:\n";
foreach ($matchingRecords as $rec) {
    echo "- ID {$rec->id}: {$rec->title} (Kriteria: {$rec->kriteria_penerbitan})\n";
}
