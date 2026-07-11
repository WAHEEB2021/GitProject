# فحص Bandit الأمني

## ملاحظة مهمة
`Bandit` أداة فحص أمني ثابت (SAST) مخصصة لكود **Python** تحديداً، وبما أن الـ Backend الأساسي لهذا المشروع مكتوب بـ **PHP**، فإن Bandit هنا يُستخدم لفحص سكربتات الاختبار Python الموجودة في `test/pytest/`، وليس فحص كود PHP نفسه.

## لفحص كود PHP الفعلي (backend/)
نستخدم أدوات مكافئة لـ Bandit لكن خاصة بـ PHP، مثل:
- `PHP_CodeSniffer` مع إضافة `security-audit`
- `Psalm` (يدعم فحوصات أمنية static analysis)
- `RIPS` (أداة فحص ثغرات PHP متخصصة)

## طريقة تشغيل Bandit على مجلد الاختبارات
```bash
pip install bandit --break-system-packages
bandit -r test/pytest/ -f txt -o test/bandit/report.txt
```

## نتيجة متوقعة (مثال)
```
Run started: ...
Test results:
    No issues identified.

Code scanned:
    Total lines of code: 45
    Total lines skipped (#nosec): 0

Run metrics:
    Total issues (by severity):
        Undefined: 0
        Low: 0
        Medium: 0
        High: 0
```
