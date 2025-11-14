<?php

try {
    $db = $argv[1] ?? 'kuliah_wfh_2025';
    $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname={$db};charset=utf8mb4", "root", "");
    $stmt = $pdo->query('SELECT COUNT(*) AS cnt FROM jenis_hewan');
    $cnt = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "COUNT: " . ($cnt['cnt'] ?? '0') . "\n";

    $rows = $pdo->query('SELECT * FROM jenis_hewan LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
    if ($rows) {
        foreach ($rows as $r) {
            echo json_encode($r, JSON_UNESCAPED_UNICODE) . "\n";
        }
    } else {
        echo "NO ROWS\n";
    }
} catch (PDOException $e) {
    echo 'ERR: ' . $e->getMessage() . "\n";
}
