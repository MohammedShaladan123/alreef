# موقع وادي الريف — Laravel

تم نقل الموقع الثابت كاملاً إلى Laravel مع حفظ HTML وCSS وJavaScript الأصلي في قاعدة البيانات.

## التشغيل

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

- الموقع: `http://127.0.0.1:8000`
- لوحة التحكم: `http://127.0.0.1:8000/admin`
- البريد الافتراضي: `admin@wadialreef.ly`
- كلمة المرور الافتراضية: `admin123`

غيّر بيانات الدخول قبل النشر من `ADMIN_EMAIL` و`ADMIN_PASSWORD_HASH` داخل `.env`. لإنشاء تشفير كلمة مرور جديدة:

```bash
php -r "echo password_hash('NEW_PASSWORD', PASSWORD_BCRYPT);"
```

لوحة التحكم تتيح تعديل ملف الصفحة كاملاً والتصميم والبرمجة، ورفع الصور والفيديو والملفات مع روابط جاهزة للاستخدام.
