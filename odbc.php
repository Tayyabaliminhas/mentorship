<?php
$server = "192.168.10.3,1433"; // host,port
$database = "eTimeMJ";
$username = "construction_solutions";
$password = "12345678";

try {
    $conn = new PDO(
        "sqlsrv:server=$server;Database=$database;TrustServerCertificate=Yes",
        $username,
        $password
    );
    echo "✅ Connection successful!";
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage();
}
