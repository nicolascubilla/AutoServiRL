<?php
$host = "localhost";
$dbname = "AutoserviRL";
$user = "postgres";
$pass = "123";

try {
   $pdo = new PDO(
    "pgsql:host=localhost;port=5433;dbname=AutoserviRL",
    "postgres",
    "123"
);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error conexión: " . $e->getMessage());
}