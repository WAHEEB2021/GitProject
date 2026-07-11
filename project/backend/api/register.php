<?php
/**
 * Register API Endpoint
 * POST /backend/api/register.php
 * Body (JSON): { "full_name": "...", "email": "...", "password": "..." }
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['error' => 'Method not allowed']));
}

$input = json_decode(file_get_contents('php://input'), true);
$fullName = trim($input['full_name'] ?? '');
$email    = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

// ===== Input Validation =====
if (empty($fullName) || empty($email) || empty($password)) {
    http_response_code(400);
    die(json_encode(['error' => 'جميع الحقول مطلوبة']));
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    die(json_encode(['error' => 'صيغة البريد الإلكتروني غير صحيحة']));
}

// سياسة كلمة مرور بسيطة (Security Requirement)
if (strlen($password) < 8) {
    http_response_code(400);
    die(json_encode(['error' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل']));
}

// ===== التحقق من عدم تكرار البريد =====
$check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
$check->execute(['email' => $email]);
if ($check->fetch()) {
    http_response_code(409);
    die(json_encode(['error' => 'هذا البريد الإلكتروني مسجل مسبقاً']));
}

// ===== تشفير كلمة المرور (Never store plain text passwords) =====
$hash = password_hash($password, PASSWORD_BCRYPT);

$insert = $pdo->prepare(
    "INSERT INTO users (full_name, email, password_hash) VALUES (:full_name, :email, :password_hash)"
);
$insert->execute([
    'full_name'     => $fullName,
    'email'         => $email,
    'password_hash' => $hash,
]);

http_response_code(201);
echo json_encode(['message' => 'تم إنشاء الحساب بنجاح'], JSON_UNESCAPED_UNICODE);
