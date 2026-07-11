# S-SDLC Project — نظام تسجيل الدخول وإدارة المستخدمين

مشروع تعليمي مبني وفق منهجية **دورة حياة التطوير الآمنة (Secure SDLC)**.

---

## 📁 هيكل المشروع
```
project/
├── frontend/           → واجهة المستخدم (HTML/CSS/JS + Bootstrap)
│   ├── index.html       → صفحة تسجيل الدخول
│   ├── register.html    → صفحة إنشاء حساب
│   ├── css/style.css
│   └── js/script.js
├── backend/             → منطق السيرفر (PHP)
│   ├── config/db.php     → الاتصال بقاعدة البيانات
│   └── api/
│       ├── login.php
│       └── register.php
├── database/
│   └── schema.sql        → مخطط قاعدة البيانات
├── requirements.txt       → كل الاعتماديات والأدوات
├── docs/                  → التوثيق الكامل
│   ├── requirements.md
│   ├── architecture.md
│   ├── threat_model.md
│   ├── security_before.md
│   └── security_after.md
├── test/
│   ├── pytest/            → اختبارات الوحدة (test_api.py)
│   └── bandit/            → توثيق الفحص الأمني
└── deploy/
    └── deploy_instructions.md
```

---

## 1️⃣ المتطلبات
انظر [`docs/requirements.md`](docs/requirements.md) — يحتوي المتطلبات الوظيفية وغير الوظيفية بالتفصيل.

## 2️⃣ معمارية المشروع
انظر [`docs/architecture.md`](docs/architecture.md):
```
Client Layer → API Gateway → Backend Layer → Security Testing → Deployment → Microservices
```

## 3️⃣ مراحل التطوير
1. **تحديد المتطلبات الأمنية**: نمذجة تهديدات (`docs/threat_model.md`) + تصميم قاعدة البيانات (`database/schema.sql`)
2. **التطوير**: PHP + MySQL + HTML/CSS/JS (Bootstrap)
3. **مقارنة الثغرات قبل/بعد**:
   - قبل التحسين: [`docs/security_before.md`](docs/security_before.md)
   - بعد التحسين: [`docs/security_after.md`](docs/security_after.md)

## 4️⃣ الاختبار
- **Unit/Integration Testing**: `test/pytest/test_api.py` (عبر مكتبة requests)
- **Static Security Testing**: `test/bandit/` (راجع الملاحظة داخل المجلد بخصوص PHP)

## 5️⃣ النشر
انظر [`deploy/deploy_instructions.md`](deploy/deploy_instructions.md) لخطوات التشغيل المحلي والنشر على الإنتاج.

## 6️⃣ الأدوات المستخدمة
| الأداة | الغرض |
|---|---|
| **GitHub** | إدارة الإصدارات والتعاون الجماعي |
| **PDO (PHP)** | الاتصال الآمن بقاعدة البيانات (Prepared Statements) |
| **pytest** | اختبار وحدات الـ API |
| **Bandit** | فحص أمني ثابت لسكربتات Python |
| **SonarQube** *(مقترح)* | فحص جودة وأمان الكود المصدري باستمرار |

---

## 🚀 تشغيل المشروع محلياً
```bash
mysql -u root -p < database/schema.sql
php -S localhost:8000
# افتح: http://localhost:8000/frontend/index.html
```

## 🔒 أبرز الممارسات الأمنية المطبّقة
- تشفير كلمات المرور (bcrypt) — لا يوجد أي تخزين نصي.
- Prepared Statements في كل استعلامات قاعدة البيانات (حماية من SQL Injection).
- التحقق من صحة المدخلات (Input Validation) على كل الحقول.
- تسجيل محاولات الدخول لكشف الأنشطة المشبوهة.
