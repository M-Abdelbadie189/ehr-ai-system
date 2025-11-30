# 🔍 كيفية التحقق من البيانات في قاعدة البيانات

## 📋 الأوامر الجاهزة (الأسهل!)

### 1. عرض جميع المستخدمين
```bash
php artisan db:show-users
```

**عرض مستخدمين حسب Role:**
```bash
php artisan db:show-users --role=doctor
php artisan db:show-users --role=patient
php artisan db:show-users --role=pharmacist
php artisan db:show-users --role=admin
```

---

### 2. عرض جميع الأدوية
```bash
php artisan db:show-drugs
```

---

### 3. عرض جميع الوصفات
```bash
php artisan db:show-prescriptions
```

**عرض وصفة محددة بالتفصيل:**
```bash
php artisan db:show-prescriptions --id=1
```

---

### 4. عرض جميع عناصر الوصفة
```bash
php artisan db:show-prescription-items
```

**عرض عناصر وصفة محددة:**
```bash
php artisan db:show-prescription-items --prescription=1
```

---

### 5. عرض جميع المواعيد
```bash
php artisan db:show-appointments
```

---

### 6. عرض جميع الإشعارات
```bash
php artisan db:show-notifications
```

**عرض إشعارات مستخدم محدد:**
```bash
php artisan db:show-notifications --user=3
```

---

## 📊 مثال على الاستخدام

### بعد إضافة مستخدم جديد:
```bash
php artisan db:show-users
```

### بعد إضافة دواء جديد:
```bash
php artisan db:show-drugs
```

### بعد إنشاء وصفة:
```bash
php artisan db:show-prescriptions
php artisan db:show-prescriptions --id=1  # للتفاصيل
```

### بعد إضافة عناصر للوصفة:
```bash
php artisan db:show-prescription-items
php artisan db:show-prescription-items --prescription=1
```

---

## 🔧 الطريقة البديلة: استخدام Tinker

### فتح Tinker:
```bash
php artisan tinker
```

### في Tinker:

**عرض المستخدمين:**
```php
User::all();
User::where('role', 'patient')->get();
```

**عرض الأدوية:**
```php
Drug::all();
```

**عرض الوصفات:**
```php
Prescription::with(['patient', 'doctor', 'items'])->get();
Prescription::find(1);
```

**عرض عناصر الوصفة:**
```php
PrescriptionItem::with(['drug', 'prescription'])->get();
```

**عرض المواعيد:**
```php
Appointment::with(['doctor', 'patient'])->get();
```

**عرض الإشعارات:**
```php
Notification::with('user')->get();
```

---

## 🗄️ الطريقة 3: استخدام SQLite Browser

### تثبيت SQLite Browser:
1. حمّل من: https://sqlitebrowser.org/
2. افتح الملف: `database/database.sqlite`
3. يمكنك رؤية جميع الجداول والبيانات

---

## 📝 ملخص الأوامر

| الأمر | الوصف |
|------|-------|
| `php artisan db:show-users` | عرض جميع المستخدمين |
| `php artisan db:show-users --role=doctor` | عرض الأطباء فقط |
| `php artisan db:show-drugs` | عرض جميع الأدوية |
| `php artisan db:show-prescriptions` | عرض جميع الوصفات |
| `php artisan db:show-prescriptions --id=1` | عرض وصفة محددة |
| `php artisan db:show-prescription-items` | عرض جميع عناصر الوصفة |
| `php artisan db:show-prescription-items --prescription=1` | عناصر وصفة محددة |
| `php artisan db:show-appointments` | عرض جميع المواعيد |
| `php artisan db:show-notifications` | عرض جميع الإشعارات |
| `php artisan db:show-notifications --user=3` | إشعارات مستخدم محدد |

---

## ✅ نصائح

1. **استخدم الأوامر الجاهزة** - أسهل وأسرع
2. **بعد أي عملية** - شغّل الأمر المناسب للتأكد من الحفظ
3. **للتفاصيل** - استخدم `--id` أو `--prescription` للتفاصيل الكاملة
4. **Tinker** - مفيد للاستعلامات المعقدة

---

**تم إنشاء هذا الملف بواسطة AI Assistant**  
**آخر تحديث: 2025-01-01**

