# تقرير الأمان: قبل التحسين (Before Remediation)

هذا الملف يوثّق نسخة أولية افتراضية من الكود قبل تطبيق معايير الأمان، لغرض المقارنة والتوثيق كما طلب الدكتور.

## مثال: كود login.php (نسخة غير آمنة - افتراضية للتوضيح فقط)

```php
<?php
$email = $_POST['email'];
$password = $_POST['password'];

// ❌ استعلام مباشر بدون Prepared Statement -> عرضة لـ SQL Injection
$query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo "تم تسجيل الدخول";
}
```

## الثغرات المكتشفة

| # | الثغرة | الخطورة | الوصف |
|---|---|---|---|
| 1 | SQL Injection | 🔴 عالية | دمج مباشر لمدخلات المستخدم داخل الاستعلام |
| 2 | Plain-text Password | 🔴 عالية | مقارنة كلمة المرور كنص صريح بدون تشفير |
| 3 | No Input Validation | 🟠 متوسطة | لا يوجد تحقق من صيغة البريد أو طول كلمة المرور |
| 4 | No Logging | 🟡 منخفضة | لا يوجد تسجيل لمحاولات الدخول (لا يمكن كشف هجمات Brute Force) |
| 5 | Verbose Errors | 🟠 متوسطة | احتمال ظهور تفاصيل تقنية للمستخدم عند الخطأ |

## نتيجة فحص Bandit/تحليل يدوي (تقريبية)
```
Issue: [B608] Possible SQL injection vector
Severity: High   Confidence: High
Location: login.php: query built from user input
```
