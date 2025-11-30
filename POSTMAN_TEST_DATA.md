# 📋 بيانات الاختبار الكاملة لـ Postman

## 🔐 1. Authentication (المصادقة)

### Base URL
```
http://127.0.0.1:8000/api
```

---

### 1.1 تسجيل الدخول (Login)

**Method:** `POST`  
**URL:** `http://127.0.0.1:8000/api/login`  
**Headers:**
```
Content-Type: application/json
```

**Body (raw JSON):**
```json
{
    "email": "admin@ehr-system.com",
    "password": "admin123456"
}
```

**أو Doctor:**
```json
{
    "email": "doctor@example.com",
    "password": "password"
}
```

**أو Patient:**
```json
{
    "email": "patient@example.com",
    "password": "password"
}
```

**أو Pharmacist:**
```json
{
    "email": "pharmacist@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "message": "Login successful",
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
    "user": {
        "id": 1,
        "name": "System Admin",
        "email": "admin@ehr-system.com",
        "role": "admin"
    }
}
```

**⚠️ احفظ الـ token من الـ response لاستخدامه في الطلبات الأخرى**

---

### 1.2 تسجيل مستخدم جديد (Register)

**Method:** `POST`  
**URL:** `http://127.0.0.1:8000/api/register`  
**Headers:**
```
Content-Type: application/json
```

**Body (raw JSON) - Patient:**
```json
{
    "name": "Ahmed Patient",
    "email": "ahmed@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "patient"
}
```

**Body (raw JSON) - Doctor:**
```json
{
    "name": "Dr. Mohamed",
    "email": "doctor@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "doctor"
}
```

**Body (raw JSON) - Pharmacist:**
```json
{
    "name": "Pharmacy Manager",
    "email": "pharmacist@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "pharmacist"
}
```

---

### 1.3 تسجيل الخروج (Logout)

**Method:** `POST`  
**URL:** `http://127.0.0.1:8000/api/logout`  
**Headers:**
```
Authorization: Bearer {your_token}
Content-Type: application/json
```

**Body:** (فارغ)

---

### 1.4 معلومات المستخدم الحالي (Me)

**Method:** `GET`  
**URL:** `http://127.0.0.1:8000/api/me`  
**Headers:**
```
Authorization: Bearer {your_token}
```

---

## 📝 2. Prescriptions (الوصفات الطبية)

### 2.1 إنشاء وصفة طبية (Doctor فقط)

**Method:** `POST`  
**URL:** `http://127.0.0.1:8000/api/prescriptions`  
**Headers:**
```
Authorization: Bearer {doctor_token}
Content-Type: application/json
```

**Body (raw JSON) - بدون صورة:**
```json
{
    "patient_id": 1,
    "notes": "Take the medicine after meals, twice daily"
}
```

**Body (form-data) - مع صورة:**
- `patient_id`: `1` (Text)
- `notes`: `Take the medicine after meals` (Text)
- `image`: [اختر ملف صورة] (File)

---

### 2.2 عرض جميع الوصفات

**Method:** `GET`  
**URL:** `http://127.0.0.1:8000/api/prescriptions`  
**Headers:**
```
Authorization: Bearer {your_token}
```

---

### 2.3 عرض وصفة محددة

**Method:** `GET`  
**URL:** `http://127.0.0.1:8000/api/prescriptions/1`  
**Headers:**
```
Authorization: Bearer {your_token}
```

---

### 2.4 تحديث وصفة (Doctor فقط)

**Method:** `PUT`  
**URL:** `http://127.0.0.1:8000/api/prescriptions/1`  
**Headers:**
```
Authorization: Bearer {doctor_token}
Content-Type: application/json
```

**Body (raw JSON):**
```json
{
    "status": "in_progress",
    "notes": "Updated notes - patient should take medicine with food"
}
```

**أو:**
```json
{
    "status": "completed"
}
```

---

### 2.5 حذف وصفة (Doctor فقط)

**Method:** `DELETE`  
**URL:** `http://127.0.0.1:8000/api/prescriptions/1`  
**Headers:**
```
Authorization: Bearer {doctor_token}
```

---

## 💊 3. Prescription Items (عناصر الوصفة)

### 3.1 إضافة عناصر للوصفة (Pharmacist فقط)

**Method:** `POST`  
**URL:** `http://127.0.0.1:8000/api/prescriptions/1/items`  
**Headers:**
```
Authorization: Bearer {pharmacist_token}
Content-Type: application/json
```

**Body (raw JSON) - دواء متوفر:**
```json
{
    "items": [
        {
            "drug_id": 1,
            "quantity": 10
        },
        {
            "drug_id": 2,
            "quantity": 5
        }
    ]
}
```

**Body (raw JSON) - دواء غير متوفر (يحتاج expected_date):**
```json
{
    "items": [
        {
            "drug_id": 1,
            "quantity": 10
        },
        {
            "drug_id": 2,
            "quantity": 5,
            "expected_date": "2025-12-15"
        }
    ]
}
```

---

### 3.2 تحديث حالة العنصر (Pharmacist فقط)

**Method:** `PATCH`  
**URL:** `http://127.0.0.1:8000/api/prescription-items/1`  
**Headers:**
```
Authorization: Bearer {pharmacist_token}
```

**Body:** (فارغ)

---

## 📅 4. Appointments (المواعيد)

### 4.1 حجز موعد (Patient فقط)

**Method:** `POST`  
**URL:** `http://127.0.0.1:8000/api/appointments`  
**Headers:**
```
Authorization: Bearer {patient_token}
Content-Type: application/json
```

**Body (raw JSON):**
```json
{
    "doctor_id": 2,
    "datetime": "2025-12-15 14:30:00"
}
```

**أمثلة أخرى:**
```json
{
    "doctor_id": 2,
    "datetime": "2025-12-20 10:00:00"
}
```

```json
{
    "doctor_id": 2,
    "datetime": "2025-12-25 16:00:00"
}
```

---

### 4.2 عرض مواعيد المريض

**Method:** `GET`  
**URL:** `http://127.0.0.1:8000/api/appointments/my`  
**Headers:**
```
Authorization: Bearer {patient_token}
```

---

### 4.3 عرض مواعيد الطبيب (Doctor فقط)

**Method:** `GET`  
**URL:** `http://127.0.0.1:8000/api/appointments/doctor`  
**Headers:**
```
Authorization: Bearer {doctor_token}
```

---

## 🔔 5. Notifications (الإشعارات)

### 5.1 عرض الإشعارات

**Method:** `GET`  
**URL:** `http://127.0.0.1:8000/api/notifications`  
**Headers:**
```
Authorization: Bearer {your_token}
```

---

### 5.2 تحديد إشعار كمقروء

**Method:** `PATCH`  
**URL:** `http://127.0.0.1:8000/api/notifications/1/read`  
**Headers:**
```
Authorization: Bearer {your_token}
```

**Body:** (فارغ)

---

## 👥 6. Admin (الإدارة) - Admin فقط

### 6.1 عرض جميع المستخدمين

**Method:** `GET`  
**URL:** `http://127.0.0.1:8000/api/admin/users`  
**Headers:**
```
Authorization: Bearer {admin_token}
```

---

### 6.2 عرض تفاصيل مستخدم

**Method:** `GET`  
**URL:** `http://127.0.0.1:8000/api/admin/users/1`  
**Headers:**
```
Authorization: Bearer {admin_token}
```

---

### 6.3 جعل مستخدم Admin

**Method:** `POST`  
**URL:** `http://127.0.0.1:8000/api/admin/users/1/make-admin`  
**Headers:**
```
Authorization: Bearer {admin_token}
```

**Body:** (فارغ)

---

### 6.4 إلغاء Admin من مستخدم

**Method:** `POST`  
**URL:** `http://127.0.0.1:8000/api/admin/users/1/remove-admin`  
**Headers:**
```
Authorization: Bearer {admin_token}
```

**Body:** (فارغ)

---

## 🧪 سيناريو اختبار كامل

### الخطوة 1: تسجيل الدخول كـ Admin
```
POST /api/login
{
    "email": "admin@ehr-system.com",
    "password": "admin123456"
}
```
**احفظ الـ token:** `admin_token`

---

### الخطوة 2: إنشاء مستخدمين للاختبار

**إنشاء Doctor:**
```
POST /api/register
{
    "name": "Dr. Ahmed",
    "email": "doctor@test.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "doctor"
}
```

**إنشاء Patient:**
```
POST /api/register
{
    "name": "Patient Test",
    "email": "patient@test.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "patient"
}
```

**إنشاء Pharmacist:**
```
POST /api/register
{
    "name": "Pharmacist Test",
    "email": "pharmacist@test.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "pharmacist"
}
```

---

### الخطوة 3: تسجيل الدخول كـ Doctor
```
POST /api/login
{
    "email": "doctor@test.com",
    "password": "password123"
}
```
**احفظ الـ token:** `doctor_token`

---

### الخطوة 4: إنشاء وصفة طبية
```
POST /api/prescriptions
Authorization: Bearer {doctor_token}
{
    "patient_id": 2,
    "notes": "Take medicine twice daily after meals"
}
```
**احفظ الـ prescription_id:** `1`

---

### الخطوة 5: تسجيل الدخول كـ Pharmacist
```
POST /api/login
{
    "email": "pharmacist@test.com",
    "password": "password123"
}
```
**احفظ الـ token:** `pharmacist_token`

---

### الخطوة 6: إضافة عناصر للوصفة
```
POST /api/prescriptions/1/items
Authorization: Bearer {pharmacist_token}
{
    "items": [
        {
            "drug_id": 1,
            "quantity": 10
        },
        {
            "drug_id": 2,
            "quantity": 5,
            "expected_date": "2025-12-20"
        }
    ]
}
```
**احفظ الـ prescription_item_id:** `1`

---

### الخطوة 7: تحديث حالة العنصر
```
PATCH /api/prescription-items/1
Authorization: Bearer {pharmacist_token}
```

---

### الخطوة 8: تسجيل الدخول كـ Patient
```
POST /api/login
{
    "email": "patient@test.com",
    "password": "password123"
}
```
**احفظ الـ token:** `patient_token`

---

### الخطوة 9: حجز موعد
```
POST /api/appointments
Authorization: Bearer {patient_token}
{
    "doctor_id": 1,
    "datetime": "2025-12-25 14:00:00"
}
```

---

### الخطوة 10: عرض الإشعارات
```
GET /api/notifications
Authorization: Bearer {patient_token}
```

---

## 📊 بيانات اختبار جاهزة

### بيانات Admin (موجودة بالفعل)
```
Email: admin@ehr-system.com
Password: admin123456
```

### بيانات اختبار مقترحة

**Doctor 1:**
```json
{
    "name": "Dr. Mohamed Ali",
    "email": "doctor1@test.com",
    "password": "password123",
    "role": "doctor"
}
```

**Doctor 2:**
```json
{
    "name": "Dr. Sara Ahmed",
    "email": "doctor2@test.com",
    "password": "password123",
    "role": "doctor"
}
```

**Patient 1:**
```json
{
    "name": "Ahmed Patient",
    "email": "patient1@test.com",
    "password": "password123",
    "role": "patient"
}
```

**Patient 2:**
```json
{
    "name": "Fatima Patient",
    "email": "patient2@test.com",
    "password": "password123",
    "role": "patient"
}
```

**Pharmacist 1:**
```json
{
    "name": "Pharmacy Manager",
    "email": "pharmacist1@test.com",
    "password": "password123",
    "role": "pharmacist"
}
```

---

## 🔧 إعداد Postman Environment

### إنشاء Environment جديد في Postman:

**Variables:**
```
base_url = http://127.0.0.1:8000/api
admin_token = (سيتم ملؤه بعد login)
doctor_token = (سيتم ملؤه بعد login)
patient_token = (سيتم ملؤه بعد login)
pharmacist_token = (سيتم ملؤه بعد login)
prescription_id = (سيتم ملؤه بعد إنشاء prescription)
prescription_item_id = (سيتم ملؤه بعد إضافة items)
```

**استخدام في Requests:**
```
URL: {{base_url}}/login
Authorization: Bearer {{doctor_token}}
```

---

## ⚠️ ملاحظات مهمة

1. **Authentication:** جميع الـ endpoints (ما عدا login و register) تحتاج token
2. **Roles:** تأكد من استخدام الـ token الصحيح للـ role المطلوب
3. **IDs:** استخدم IDs صحيحة من قاعدة البيانات
4. **Dates:** استخدم تواريخ في المستقبل للمواعيد
5. **Drugs:** تأكد من وجود drugs في قاعدة البيانات قبل إضافة items

---

## 🎯 Quick Test Checklist

- [ ] Login كـ Admin
- [ ] Register مستخدمين جدد (Doctor, Patient, Pharmacist)
- [ ] Login كـ Doctor
- [ ] إنشاء Prescription
- [ ] Login كـ Pharmacist
- [ ] إضافة Items للـ Prescription
- [ ] تحديث حالة Item
- [ ] Login كـ Patient
- [ ] حجز Appointment
- [ ] عرض Notifications
- [ ] Login كـ Admin
- [ ] عرض جميع Users
- [ ] جعل مستخدم Admin

---

## 📝 مثال على Postman Collection Structure

```
EHR System API
├── Authentication
│   ├── Login (Admin)
│   ├── Login (Doctor)
│   ├── Login (Patient)
│   ├── Login (Pharmacist)
│   ├── Register (Doctor)
│   ├── Register (Patient)
│   ├── Register (Pharmacist)
│   ├── Logout
│   └── Me
├── Prescriptions
│   ├── Create Prescription
│   ├── Get All Prescriptions
│   ├── Get Prescription by ID
│   ├── Update Prescription
│   └── Delete Prescription
├── Prescription Items
│   ├── Add Items to Prescription
│   └── Mark Item as Available
├── Appointments
│   ├── Book Appointment
│   ├── Get My Appointments
│   └── Get Doctor Appointments
├── Notifications
│   ├── Get Notifications
│   └── Mark as Read
└── Admin
    ├── Get All Users
    ├── Get User Details
    ├── Make User Admin
    └── Remove Admin
```

---

## 🚀 نصائح للاختبار

1. **ابدأ بـ Login** دائماً للحصول على token
2. **احفظ الـ IDs** من الـ responses لاستخدامها في الطلبات التالية
3. **استخدم Environment Variables** في Postman لتسهيل الاختبار
4. **اختبر كل Role** بشكل منفصل
5. **تحقق من الـ Status Codes** (200, 201, 401, 403, 422, 500)

---

## 📞 في حالة وجود مشاكل

### خطأ 401 (Unauthenticated)
- تأكد من إضافة `Authorization: Bearer {token}` في Headers
- تأكد من أن الـ token صحيح وغير منتهي الصلاحية

### خطأ 403 (Forbidden)
- تأكد من أن المستخدم له الـ role الصحيح
- تأكد من استخدام الـ token الصحيح

### خطأ 422 (Validation Failed)
- تحقق من البيانات المرسلة
- تأكد من أن جميع الحقول المطلوبة موجودة
- تحقق من صحة البيانات (IDs موجودة، dates صحيحة، إلخ)

### خطأ 500 (Internal Server Error)
- تحقق من الـ logs في `storage/logs/laravel.log`
- تأكد من أن قاعدة البيانات متصلة
- تأكد من تشغيل migrations و seeders

---

**تم إنشاء هذا الملف بواسطة AI Assistant**  
**آخر تحديث: 2025-01-01**

