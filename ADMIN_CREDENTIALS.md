# 👑 بيانات الـ Admin الجاهزة

## 📋 معلومات الحساب

### بيانات تسجيل الدخول:
```
📧 Email:    admin@ehr-system.com
🔑 Password: admin123456
👤 Name:     System Administrator
🔐 Role:     admin (Full Access)
```

---

## 🚀 كيفية الاستخدام

### 1. إنشاء/تحديث الـ Admin:
```bash
php artisan db:seed --class=AdminSeeder
```

أو لتشغيل جميع الـ Seeders:
```bash
php artisan db:seed
```

---

### 2. تسجيل الدخول:
```http
POST http://127.0.0.1:8000/api/login
Content-Type: application/json

{
    "email": "admin@ehr-system.com",
    "password": "admin123456"
}
```

**Response:**
```json
{
    "message": "Login successful",
    "token": "1|xxxxxxxxxxxxxxxxxxxxx",
    "user": {
        "id": 1,
        "name": "System Administrator",
        "email": "admin@ehr-system.com",
        "role": "admin"
    }
}
```

---

## 🔐 صلاحيات الـ Admin

الـ Admin لديه **صلاحيات كاملة** ويمكنه:

### ✅ إدارة المستخدمين:
- عرض جميع المستخدمين: `GET /api/admin/users`
- عرض تفاصيل مستخدم: `GET /api/admin/users/{id}`
- جعل مستخدم Admin: `POST /api/admin/users/{id}/make-admin`
- إلغاء صلاحية Admin: `POST /api/admin/users/{id}/remove-admin`

### ✅ إدارة الأدوية:
- إنشاء دواء: `POST /api/drugs`
- تحديث دواء: `PUT /api/drugs/{id}`
- حذف دواء: `DELETE /api/drugs/{id}`
- عرض جميع الأدوية: `GET /api/drugs`

### ✅ إدارة الوصفات الطبية:
- عرض جميع الوصفات: `GET /api/prescriptions`
- عرض وصفة معينة: `GET /api/prescriptions/{id}`

### ✅ إدارة جداول الأطباء:
- إنشاء/تحديث جدول: `POST /api/doctor-schedules`
- عرض الجداول: `GET /api/doctor-schedules`
- عرض المواعيد المتاحة: `GET /api/doctor-schedules/available-slots`
- حذف جدول: `DELETE /api/doctor-schedules/{id}`

### ✅ إدارة الحجوزات:
- عرض جميع الحجوزات: `GET /api/drug-reservations/pending`

### ✅ إرسال الإشعارات:
- إرسال إشعار لأي مستخدم: `POST /api/notifications/send`

### ✅ الوصول لجميع الـ Endpoints:
- يمكن للـ Admin الوصول لأي endpoint في النظام

---

## ⚠️ تحذيرات أمنية

1. **غير كلمة المرور في الإنتاج:**
   - كلمة المرور الافتراضية `admin123456` للاختبار فقط
   - يجب تغييرها فوراً في بيئة الإنتاج

2. **لا تشارك بيانات الـ Admin:**
   - هذه بيانات حساسة
   - لا تضعها في الكود المصدري (Git)
   - استخدم متغيرات البيئة (`.env`) في الإنتاج

3. **استخدم HTTPS في الإنتاج:**
   - تأكد من استخدام HTTPS عند إرسال بيانات تسجيل الدخول

---

## 🔄 تحديث الـ Admin

الـ `AdminSeeder` يستخدم `updateOrCreate`، مما يعني:
- إذا كان الـ Admin موجود → يتم تحديثه
- إذا لم يكن موجود → يتم إنشاؤه
- **دائماً** يتم التأكد من أن `role = 'admin'`

---

## 📝 ملاحظات

- الـ Admin يتم إنشاؤه تلقائياً عند تشغيل `php artisan db:seed`
- إذا تم حذف الـ Admin بالخطأ، شغّل الـ Seeder مرة أخرى
- الـ Admin **لا يمكن** إنشاؤه من خلال `/api/register` (الـ role يجب أن يكون: patient, doctor, pharmacist, employee)

---

**تم إنشاء هذا الملف بواسطة AI Assistant**  
**آخر تحديث: 2025-11-26**

