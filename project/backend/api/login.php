<?php
/**
 * Login API Endpoint
 * POST /backend/api/login.php
 * Body (JSON): { "email": "...", "password": "..." }
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

// السماح فقط بطلبات POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['error' => 'Method not allowed']));
}

$input = json_decode(file_get_contents('php://input'), true);
$email    = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

// ===== تحقق أساسي من صحة المدخلات (Input Validation) =====
if (empty($email) || empty($password)) {
    http_response_code(400);
    die(json_encode(['error' => 'الرجاء إدخال البريد الإلكتروني وكلمة المرور']));
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    die(json_encode(['error' => 'صيغة البريد الإلكتروني غير صحيحة']));
}

// ===== جلب المستخدم عبر Prepared Statement (يحمي من SQL Injection) =====
$stmt = $pdo->prepare("SELECT id, full_name, email, password_hash, role FROM users WHERE email = :email LIMIT 1");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$success = false;

if ($user && password_verify($password, $user['password_hash'])) {
    $success = true;
    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role']    = $user['role'];

    $response = [
        'message' => 'تم تسجيل الدخول بنجاح',
        'user' => [
            'id' => $user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]
    ];
} else {
    $response = ['error' => 'بيانات الدخول غير صحيحة'];
}

// تسجيل محاولة الدخول (Security Logging - يساعد في كشف هجمات Brute Force)
$log = $pdo->prepare("INSERT INTO login_attempts (email, ip_address, success) VALUES (:email, :ip, :success)");
$log->execute(['email' => $email, 'ip' => $ip, 'success' => $success]);

if (!$success) {
    http_response_code(401);
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
