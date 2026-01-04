<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=information_schema', 'root', 'root@21', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $st = $pdo->prepare("SELECT COLUMN_NAME FROM COLUMNS WHERE TABLE_SCHEMA='task_matrix' AND TABLE_NAME='leads'");
    $st->execute();
    $cols = $st->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode($cols);
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage();
}
