# معمارية المشروع (Architecture)

## المخطط العام

```
[ Client Layer ]  →  [ API Gateway ]  →  [ Backend Layer ]  →  [ Security Testing ]  →  [ Deployment / CI-CD ]  →  [ Microservices ]
```

## شرح الطبقات

### 1. Client Layer (طبقة العميل)
صفحات HTML/CSS/JS + Bootstrap، مسؤولة عن واجهة المستخدم وإرسال الطلبات عبر Fetch API بصيغة JSON.

### 2. API Gateway
في هذا المشروع، مجلد `backend/api/` يمثل نقطة الدخول لكل الطلبات (login.php, register.php)، وهو المكان الذي يستقبل فيه السيرفر طلبات الواجهة الأمامية.

### 3. Backend Layer
ملفات PHP التي تحتوي منطق العمل (Business Logic): التحقق من صحة البيانات، التواصل مع قاعدة البيانات عبر PDO، تشفير كلمات المرور.

### 4. Security Testing
تُطبَّق أدوات فحص أمني (Bandit على سكربتات الاختبار، مراجعة يدوية على كود PHP) قبل اعتماد أي إصدار جديد.

### 5. Deployment
رفع المشروع لبيئة الإنتاج بعد التأكد من اجتيازه كل مراحل الاختبار (انظر `deploy/`).

### 6. Microservices (توسع مستقبلي)
حالياً المشروع Monolithic (وحدة واحدة)، لكن الهيكلة (فصل frontend/backend/database) تسمح بتحويل كل جزء لخدمة مستقلة مستقبلاً.

## هيكل المجلدات
```
project/
├── frontend/       → واجهة المستخدم
├── backend/        → منطق السيرفر (PHP)
├── database/       → مخطط قاعدة البيانات
├── requirements.txt
├── docs/           → كل التوثيق
├── test/
│   ├── pytest/     → اختبارات الوحدة عبر Python (تختبر الـ API)
│   └── bandit/     → فحص أمني ثابت
└── deploy/         → تعليمات وسكربتات النشر
```
