<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Use the DB connection to list tables
$connection = Illuminate\Support\Facades\DB::connection();
$database = $connection->getDatabaseName();
$rows = $connection->select('SHOW TABLES');

// Normalize keys and print JSON
$result = [];
foreach ($rows as $r) {
    $arr = (array) $r;
    $result[] = array_values($arr)[0];
}
echo json_encode(['database' => $database, 'tables' => $result], JSON_PRETTY_PRINT);
