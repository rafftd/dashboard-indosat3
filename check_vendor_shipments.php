<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Checking Vendor Shipments ===" . PHP_EOL;
echo PHP_EOL;

$shipments = DB::table('vendor_shipments')
    ->select('id', 'resi_pengiriman', 'nama_vendor', 'foto_resi')
    ->orderBy('id', 'desc')
    ->get();

echo "Total shipments: " . count($shipments) . PHP_EOL;
echo PHP_EOL;

if (count($shipments) > 0) {
    foreach ($shipments as $ship) {
        echo "ID: {$ship->id}" . PHP_EOL;
        echo "Resi: {$ship->resi_pengiriman}" . PHP_EOL;
        echo "Vendor: {$ship->nama_vendor}" . PHP_EOL;
        echo "Foto Resi: " . ($ship->foto_resi ?? 'NULL') . PHP_EOL;
        
        if ($ship->foto_resi) {
            $fullPath = __DIR__ . '/storage/app/public/vendor-resi/' . $ship->foto_resi;
            echo "File exists: " . (file_exists($fullPath) ? 'YES' : 'NO') . PHP_EOL;
            echo "URL: /storage/vendor-resi/{$ship->foto_resi}" . PHP_EOL;
        }
        
        echo "---" . PHP_EOL;
    }
} else {
    echo "No shipments found!" . PHP_EOL;
}
