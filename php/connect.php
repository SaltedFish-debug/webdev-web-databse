<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'webdev_final';

$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);


function NextId($pdo, $table, $column, $prefix)
{
    $start = strlen($prefix) + 1;
    $last  = (int) $pdo->query("SELECT MAX(CAST(SUBSTRING($column, $start) AS UNSIGNED))
                                FROM $table
                                WHERE $column REGEXP '^{$prefix}[0-9]+\$'")->fetchColumn();

    return $prefix . str_pad($last + 1, 3, '0', STR_PAD_LEFT);
}
?>
