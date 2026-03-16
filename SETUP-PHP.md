# تشغيل مشروع Laravel على Windows

الخطأ `php is not recognized` يعني أن **PHP غير مثبت** أو غير مضاف إلى الـ PATH.

---

## الخيار 1: تثبيت Laragon (الأبسط — يُوصى به)

1. حمّل **Laragon** من: https://laragon.org/download/
2. ثبّت البرنامج وافتحه.
3. من القائمة: **Start All** (يشغّل Apache/Nginx و PHP و MySQL).
4. من **Terminal** داخل Laragon نفّذ:
   ```bash
   cd C:\path\to\marketplace
   php artisan migrate
   php artisan serve
   ```
   أو استخدم المسار الفعلي لمجلد المشروع لديك.

بهذا يكون `php` متاحاً في الطرفية دون إعداد PATH يدوي.

---

## الخيار 2: تثبيت XAMPP ثم إضافة PHP إلى PATH

1. حمّل **XAMPP** من: https://www.apachefriends.org/
2. ثبّت XAMPP (يُثبّت PHP غالباً في `C:\xampp\php`).
3. أضف PHP إلى الـ PATH:
   - ابحث في Windows عن **"تعديل متغيرات البيئة"** أو **Edit environment variables**.
   - اضغط **Environment Variables**.
   - تحت **System variables** اختر **Path** ثم **Edit** → **New**.
   - أضف المسار إلى مجلد PHP، مثلاً: `C:\xampp\php`
   - اضغط **OK** في كل النوافذ.
4. **أغلق PowerShell أو CMD وافتحه من جديد** ثم جرّب:
   ```bash
   php -v
   cd "d:\Progreming progect\Projects\marketplace"
   php artisan serve
   ```

---

## الخيار 3: استخدام المسار الكامل لـ php (إذا كان مثبتاً)

إذا كنت تعرف مكان `php.exe` (مثلاً من XAMPP أو Laragon)، استخدم المسار الكامل:

```powershell
# مثال إذا كان PHP في XAMPP:
& "C:\xampp\php\php.exe" artisan serve

# مثال إذا كان في Laragon (غيّر الإصدار حسب مجلدك):
& "C:\laragon\bin\php\php-8.2.0-Win32-vs16-x64\php.exe" artisan serve
```

استبدل المسار بمسار الـ `php.exe` عندك.

---

## بعد أن يعمل أمر php

من مجلد المشروع نفّذ:

```powershell
cd "d:\Progreming progect\Projects\marketplace"
php artisan migrate
php artisan serve
```

ثم افتح المتصفح على: **http://127.0.0.1:8000**
