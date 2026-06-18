<?php

$host = "localhost";
$database = "a30104373_scp_a3";
$username = "a30104373_scpuser";
$password = "YOUR_DATABASE_PASSWORD";

try {
    $connection = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );

    $connection->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $error) {
    die("Database connection failed: " . $error->getMessage());
}
?>