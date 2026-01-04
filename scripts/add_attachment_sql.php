<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=task_matrix', 'root', 'root@21', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("ALTER TABLE `leads` ADD COLUMN `attachment` VARCHAR(255) NULL AFTER `message`;");
    echo "OK";
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage();
}
