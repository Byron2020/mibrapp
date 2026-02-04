<?php
// ==============================
// CORS + HEADERS
// ==============================
header("Access-Control-Allow-Origin: http://localhost:8100");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");
//header("Access-Control-Allow-Origin: https://tudominio.com");

// PRE-FLIGHT
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ==============================
// CONFIG + ERRORES (solo desarrollo)
// ==============================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../config/database.php";

// ==============================
// LEER INPUT (JSON o FORM)
// ==============================
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    $data = $_POST;
}

// ==============================
// VALIDACIÓN
// ==============================
if (
    empty($data['cedula']) ||
    empty($data['password'])
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Datos incompletos"
    ]);
    exit;
}

$cedula   = trim($data['cedula']);
$password = $data['password'];

// ==============================
// BUSCAR USUARIO
// ==============================
$sql = "SELECT id_usuario, cedu_usuario, nomb_usuario, pass_usuario
        FROM t_usuarios
        WHERE cedu_usuario = :cedula
          AND esta_usuario = 1
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(":cedula", $cedula, PDO::PARAM_STR);
$stmt->execute();

$user = $stmt->fetch();

if (!$user) {
    echo json_encode([
        "success" => false,
        "message" => "Usuario no encontrado"
    ]);
    exit;
}

// ==============================
// VERIFICAR CONTRASEÑA
// ==============================
if (!password_verify($password, $user['pass_usuario'])) {
    echo json_encode([
        "success" => false,
        "message" => "Contraseña incorrecta"
    ]);
    exit;
}

// ==============================
// GENERAR TOKEN (5 HORAS)
// ==============================
$token   = bin2hex(random_bytes(32));
$expires = time() + (60 * 60 * 5); // 5 HORAS

// (Opcional) Guardar token en BD si quieres controlar sesiones
// UPDATE t_usuarios SET api_token = :token, token_expira = :expira WHERE id_usuario = :id

// ==============================
// RESPUESTA OK
// ==============================
echo json_encode([
    "success" => true,
    "token"   => $token,
    "expires" => $expires,
    "user" => [
        "id"     => $user['id_usuario'],
        "cedula" => $user['cedu_usuario'],
        "nombre" => $user['nomb_usuario']
    ]
]);
