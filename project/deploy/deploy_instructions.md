# تعليمات النشر (Deployment)

## المتطلبات على السيرفر
- PHP 8.1+ مع امتدادي `pdo_mysql` و `mysqli`
- MySQL 8.0+
- خادم ويب (Apache/Nginx) أو استخدام PHP Built-in Server للتجربة المحلية

## خطوات النشر المحلي (للتجربة)

```bash
# 1. إنشاء قاعدة البيانات
mysql -u root -p < database/schema.sql

# 2. ضبط متغيرات البيئة (بدل تعديل الكود مباشرة)
export DB_HOST=localhost
export DB_NAME=sdlc_project_db
export DB_USER=root
export DB_PASS=yourpassword

# 3. تشغيل السيرفر المحلي من جذر المشروع
php -S localhost:8000

# 4. افتح المتصفح على
# http://localhost:8000/frontend/index.html
```

## خطوات النشر على بيئة الإنتاج (Production)
1. رفع الكود عبر Git إلى السيرفر (`git pull` بعد كل تحديث معتمد).
2. التأكد من تفعيل HTTPS (شهادة SSL).
3. عدم تفعيل `display_errors` في PHP على الإنتاج (`php.ini` → `display_errors = Off`).
4. ضبط صلاحيات الملفات بحيث لا يكون `config/db.php` قابل للقراءة العامة عبر الويب مباشرة.
5. (اختياري) استخدام Docker لتوحيد بيئة التشغيل بين التطوير والإنتاج.

## خط CI/CD مقترح (مبسّط)
```
Push to GitHub → تشغيل pytest تلقائياً → تشغيل Bandit → لو نجح كل شيء → نشر تلقائي على السيرفر
```
