<?php
/**
 * ملف الاتصال بقاعدة البيانات
 * يستخدم PDO لأنه أكثر أماناً من mysqli القديمة (يدعم Prepared Statements بسهولة)
 */

// أفضل ممارسة أمنية: عدم كتابة بيانات الاتصال الحساسة مباشرة بالكود
// في بيئة حقيقية استخدم متغيرات البيئة (Environment Variables) بدل هذا
$host     = getenv('DB_HOST') ?: 'localhost';
$dbname   = getenv('DB_NAME') ?: 'sdlc_project_db';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // يحمي من SQL Injection بشكل أقوى
        ]
    );
} catch (PDOException $e) {
    // لا تعرض تفاصيل الخطأ الحقيقية للمستخدم (Security Best Practice)
    error_log("DB Connection Error: " . $e->getMessage());
    http_response_code(500);
    die(json_encode(['error' => 'خطأ في الاتصال بالخادم، حاول لاحقاً']));
}
