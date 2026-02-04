<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require_once "../config/database.php";

$sql = "SELECT id_usuario, nomb_usuario, cedu_usuario FROM t_usuarios WHERE esta_usuario = 1";
$stmt = $pdo->query($sql);

echo json_encode($stmt->fetchAll());
