<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Checking Database ===" . PHP_EOL;
echo "Database: " . config('database.connections.pgsql.database') . PHP_EOL;
echo PHP_EOL;

$users = DB::table('users')->get();
echo "Total users: " . count($users) . PHP_EOL;
echo PHP_EOL;

if (count($users) > 0) {
    foreach ($users as $user) {
        echo "ID: {$user->id}" . PHP_EOL;
        echo "Username: {$user->name}" . PHP_EOL;
        echo "Role: {$user->role}" . PHP_EOL;
        echo "---" . PHP_EOL;
    }
} else {
    echo "No users found in database!" . PHP_EOL;
}
