<?php
/*
$host = "localhost";
$db   = "omodxbev_sisinventario";
$user = "omodxbev_sisinventario";
$pass = "HUMMVeAG5CdngJkQyDLq";
$charset = "utf8mb4";
*/

$host = "localhost";
$db   = "db_siscom";
$user = "root";
$pass = "";
$charset = "utf8mb4";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=$charset",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error de conexión a la base de datos",
        "error" => $e->getMessage()
    ]);
    exit;
}

