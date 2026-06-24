<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Checking posm_requests Table Structure ===" . PHP_EOL;
echo PHP_EOL;

$columns = DB::select("SELECT column_name, data_type, is_nullable 
                       FROM information_schema.columns 
                       WHERE table_name = 'posm_requests' 
                       AND table_schema = 'public'
                       ORDER BY ordinal_position");

foreach ($columns as $column) {
    echo "{$column->column_name} | {$column->data_type} | Nullable: {$column->is_nullable}" . PHP_EOL;
}
