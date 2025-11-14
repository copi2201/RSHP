<?php

try {
    $db = 'kuliah_wfh_2025';
    $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname={$db};charset=utf8mb4", "root", "");
    $sql = "SELECT p.*, u.* FROM pemilik p LEFT JOIN `user` u ON p.iduser = u.iduser LIMIT 20";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($rows, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
} catch (PDOException $e) {
    echo 'ERR: ' . $e->getMessage() . "\n";
}
