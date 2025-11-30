# 🗑️ كيفية حذف الـ Admin (رغم الحماية)

## ⚠️ تحذير مهم

**حذف الـ Admin قد يسبب مشاكل في النظام!**
- بعض الـ Endpoints تحتاج Admin
- قد تحتاج Admin لإدارة المستخدمين
- تأكد من وجود admin آخر قبل الحذف

---

## 🔓 الطرق المختلفة لحذف الـ Admin

### الطريقة 1: تعطيل الحماية مؤقتاً (الأسهل)

#### الخطوة 1: تعطيل الحماية في `User.php`

افتح `app/Models/User.php` وعلّق الكود:

```php
protected static function booted(): void
{
    // تعليق الحماية مؤقتاً
    /*
    static::deleting(function (User $user) {
        if ($user->email === 'admin@ehr-system.com' && $user->role === 'admin') {
            return false;
        }
    });
    */
}
```

#### الخطوة 2: حذف الـ Admin

```php
// في Tinker أو Controller
$admin = User::where('email', 'admin@ehr-system.com')->first();
$admin->delete();
```

#### الخطوة 3: إعادة تفعيل الحماية

أزل التعليق من الكود في `User.php`.

---

### الطريقة 2: حذف مباشر من قاعدة البيانات

#### MySQL:
```sql
DELETE FROM users WHERE email = 'admin@ehr-system.com';
```

#### SQLite:
```sql
DELETE FROM users WHERE email = 'admin@ehr-system.com';
```

**ملاحظة:** 
- سيتم إعادة إنشاء الـ admin عند أول request (بسبب `AppServiceProvider`)
- لحذف نهائي، يجب تعطيل `AppServiceProvider` أيضاً

---

### الطريقة 3: استخدام `deleteQuietly()` (تجاوز Events)

```php
// في Tinker
$admin = User::where('email', 'admin@ehr-system.com')->first();
$admin->deleteQuietly(); // يتجاوز Model Events
```

**لكن:** سيتم إعادة إنشاءه من `AppServiceProvider` عند أول request.

---

### الطريقة 4: حذف نهائي (تعطيل كل الحماية)

#### الخطوة 1: تعطيل `User.php` Events

في `app/Models/User.php`:
```php
protected static function booted(): void
{
    // تعليق كل الكود
}
```

#### الخطوة 2: تعطيل `AppServiceProvider`

في `app/Providers/AppServiceProvider.php`:
```php
public function boot(): void
{
    // تعليق كل الكود
}
```

#### الخطوة 3: حذف الـ Admin

```php
$admin = User::where('email', 'admin@ehr-system.com')->first();
$admin->delete();
```

أو من قاعدة البيانات:
```sql
DELETE FROM users WHERE email = 'admin@ehr-system.com';
```

---

## 🛠️ استخدام Artisan Tinker

### فتح Tinker:
```bash
php artisan tinker
```

### حذف الـ Admin:
```php
$admin = \App\Models\User::where('email', 'admin@ehr-system.com')->first();
$admin->delete();
```

---

## 🔄 إعادة إنشاء الـ Admin بعد الحذف

### الطريقة 1: استخدام Seeder
```bash
php artisan db:seed --class=AdminSeeder
```

### الطريقة 2: استخدام Artisan Command
```bash
php artisan admin:ensure
```

### الطريقة 3: استخدام Tinker
```php
\App\Models\User::create([
    'name' => 'System Administrator',
    'email' => 'admin@ehr-system.com',
    'password' => \Illuminate\Support\Facades\Hash::make('admin123456'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);
```

---

## 📋 خطوات الحذف الكاملة (موصى بها)

### 1. إنشاء Admin آخر أولاً:
```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Backup Admin',
    'email' => 'backup-admin@ehr-system.com',
    'password' => \Illuminate\Support\Facades\Hash::make('secure_password'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);
```

### 2. تعطيل الحماية مؤقتاً:
- علّق الكود في `app/Models/User.php` (booted method)
- علّق الكود في `app/Providers/AppServiceProvider.php` (boot method)

### 3. حذف الـ Admin:
```php
$admin = \App\Models\User::where('email', 'admin@ehr-system.com')->first();
$admin->delete();
```

### 4. إعادة تفعيل الحماية:
- أزل التعليق من الكود

---

## ⚡ الطريقة السريعة (من قاعدة البيانات)

### MySQL:
```sql
-- 1. إنشاء admin جديد أولاً
INSERT INTO users (name, email, password, role, email_verified_at, created_at, updated_at)
VALUES (
    'New Admin',
    'new-admin@ehr-system.com',
    '$2y$12$...', -- Hash للـ password
    'admin',
    NOW(),
    NOW(),
    NOW()
);

-- 2. حذف الـ admin القديم
DELETE FROM users WHERE email = 'admin@ehr-system.com';
```

**ملاحظة:** 
- يجب Hash الـ password أولاً
- أو استخدم Tinker لإنشاء admin جديد

---

## 🎯 الطريقة الموصى بها (الأسهل)

### استخدام Tinker:

```bash
php artisan tinker
```

```php
// 1. إنشاء admin جديد
$newAdmin = \App\Models\User::create([
    'name' => 'New Admin',
    'email' => 'new-admin@ehr-system.com',
    'password' => \Illuminate\Support\Facades\Hash::make('new_password'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);

// 2. تعطيل الحماية مؤقتاً (في ملف User.php أولاً)
// ثم حذف الـ admin القديم
$oldAdmin = \App\Models\User::where('email', 'admin@ehr-system.com')->first();
$oldAdmin->deleteQuietly(); // أو $oldAdmin->delete() بعد تعطيل الحماية
```

---

## ✅ الخلاصة

**أسهل طريقة:**
1. علّق الحماية في `User.php` و `AppServiceProvider.php`
2. احذف الـ admin من Tinker أو قاعدة البيانات
3. أزل التعليق من الكود

**أو:**
- احذف مباشرة من قاعدة البيانات (MySQL/SQLite)
- لكن سيتم إعادة إنشاؤه عند أول request
- لحذف نهائي، يجب تعطيل `AppServiceProvider` أيضاً

---

**تم إنشاء هذا الملف بواسطة AI Assistant**  
**آخر تحديث: 2025-11-26**

