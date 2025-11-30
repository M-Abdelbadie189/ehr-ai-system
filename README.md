# EHR System - Medical/Clinic Management Backend API

نظام إدارة العيادات الطبية - Backend API باستخدام Laravel

## 📋 جدول المحتويات

- [المقدمة](#المقدمة)
- [المتطلبات](#المتطلبات)
- [التثبيت](#التثبيت)
- [الإعداد](#الإعداد)
- [الأدوار](#الأدوار)
- [API Endpoints](#api-endpoints)
- [Authentication](#authentication)
- [الاختبارات](#الاختبارات)
- [التوثيق](#التوثيق)

---

## 🎯 المقدمة

نظام إدارة العيادات الطبية (EHR System) هو نظام شامل لإدارة:
- الوصفات الطبية
- المواعيد
- الأدوية والمخزون
- الإشعارات
- إدارة المستخدمين

---

## 📦 المتطلبات

- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Laravel >= 11.0
- Laravel Sanctum

---

## 🚀 التثبيت

```bash
# Clone the repository
git clone <repository-url>

# Navigate to project directory
cd ehr-ai-backend

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database (creates admin account)
php artisan db:seed

# Link storage
php artisan storage:link
```

---

## ⚙️ الإعداد

### 1. إعداد قاعدة البيانات

قم بتعديل ملف `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ehr_system
DB_USERNAME=root
DB_PASSWORD=
```

### 2. حساب Admin الافتراضي

بعد تشغيل `php artisan db:seed`، سيتم إنشاء حساب admin:

```
Email: admin@ehr-system.com
Password: admin123456
```

⚠️ **مهم:** قم بتغيير كلمة المرور بعد أول تسجيل دخول!

---

## 👥 الأدوار

النظام يدعم 4 أدوار:

1. **admin** - الإدارة الكاملة
2. **doctor** - الأطباء
3. **patient** - المرضى
4. **pharmacist** - الصيادلة

---

## 🔐 Authentication

جميع الـ API endpoints محمية بـ Laravel Sanctum.

### الحصول على Token

```http
POST /api/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

### استخدام Token

```http
Authorization: Bearer {your-token}
```

---

## 📡 API Endpoints

### Base URL
```
http://localhost:8000/api
```

---

### 1. Prescriptions (الوصفات الطبية)

#### إنشاء وصفة طبية (Doctor فقط)
```http
POST /api/prescriptions
Authorization: Bearer {token}
Content-Type: application/json

{
  "patient_id": 1,
  "image": "file", // optional
  "notes": "Take medicine twice daily" // optional
}
```

**Response:**
```json
{
  "id": 1,
  "patient_id": 1,
  "doctor_id": 2,
  "image_path": "prescriptions/xxx.jpg",
  "notes": "Take medicine twice daily",
  "status": "new",
  "created_at": "2025-11-26T10:00:00.000000Z"
}
```

#### عرض الوصفات
```http
GET /api/prescriptions
Authorization: Bearer {token}
```

#### عرض وصفة محددة
```http
GET /api/prescriptions/{id}
Authorization: Bearer {token}
```

#### تحديث وصفة (Doctor فقط)
```http
PUT /api/prescriptions/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "status": "in_progress", // optional: new, in_progress, completed
  "notes": "Updated notes" // optional
}
```

#### حذف وصفة (Doctor فقط)
```http
DELETE /api/prescriptions/{id}
Authorization: Bearer {token}
```

---

### 2. Prescription Items (عناصر الوصفة)

#### إضافة عناصر للوصفة (Pharmacist فقط)
```http
POST /api/prescriptions/{prescription_id}/items
Authorization: Bearer {token}
Content-Type: application/json

{
  "items": [
    {
      "drug_id": 1,
      "quantity": 10
    },
    {
      "drug_id": 2,
      "quantity": 5,
      "expected_date": "2025-12-01" // required if drug not available
    }
  ]
}
```

**Response:**
```json
{
  "message": "Prescription items added successfully",
  "items": [...],
  "prescription": {...}
}
```

#### تحديث حالة العنصر (Pharmacist فقط)
```http
PATCH /api/prescription-items/{item_id}
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "Item marked as available and stock decreased",
  "item": {...},
  "drug_stock": 40
}
```

---

### 3. Appointments (المواعيد)

#### حجز موعد (Patient فقط)
```http
POST /api/appointments
Authorization: Bearer {token}
Content-Type: application/json

{
  "doctor_id": 2,
  "datetime": "2025-12-01 14:00:00"
}
```

**Response:**
```json
{
  "message": "Appointment booked successfully",
  "appointment": {
    "id": 1,
    "doctor_id": 2,
    "patient_id": 1,
    "datetime": "2025-12-01 14:00:00",
    "status": "booked"
  }
}
```

#### عرض مواعيد المريض
```http
GET /api/appointments/my
Authorization: Bearer {token}
```

#### عرض مواعيد الطبيب (Doctor فقط)
```http
GET /api/appointments/doctor
Authorization: Bearer {token}
```

---

### 4. Notifications (الإشعارات)

#### عرض الإشعارات
```http
GET /api/notifications
Authorization: Bearer {token}
```

**Response:**
```json
[
  {
    "id": 1,
    "user_id": 1,
    "title": "Your drug is now available",
    "body": "Drug X from your prescription is now available...",
    "is_read": false,
    "created_at": "2025-11-26T10:00:00.000000Z"
  }
]
```

#### تحديد إشعار كمقروء
```http
PATCH /api/notifications/{id}/read
Authorization: Bearer {token}
```

---

### 5. Admin (الإدارة)

جميع endpoints الإدارة تتطلب `role: admin`

#### عرض جميع المستخدمين
```http
GET /api/admin/users
Authorization: Bearer {token}
```

#### عرض تفاصيل مستخدم
```http
GET /api/admin/users/{user_id}
Authorization: Bearer {token}
```

#### جعل مستخدم admin
```http
POST /api/admin/users/{user_id}/make-admin
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "User has been granted admin access",
  "user": {
    "id": 1,
    "name": "User Name",
    "email": "user@example.com",
    "role": "admin"
  }
}
```

#### إلغاء admin من مستخدم
```http
POST /api/admin/users/{user_id}/remove-admin
Authorization: Bearer {token}
```

---

## 🧪 الاختبارات

### تشغيل الاختبارات

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter PrescriptionTest

# Run with coverage
php artisan test --coverage
```

### الاختبارات المتوفرة

- ✅ `PrescriptionTest` - اختبارات الوصفات الطبية
- ✅ `AppointmentTest` - اختبارات المواعيد
- ✅ `PharmacyTest` - اختبارات الصيدلية
- ✅ `AdminTest` - اختبارات الإدارة

---

## 📊 قاعدة البيانات

### الجداول الرئيسية

- `users` - المستخدمون
- `prescriptions` - الوصفات الطبية
- `prescription_items` - عناصر الوصفة
- `drugs` - الأدوية
- `appointments` - المواعيد
- `notifications` - الإشعارات

---

## 🔒 الأمان

- جميع الـ endpoints محمية بـ `auth:sanctum`
- Role-based authorization باستخدام `CheckRole` middleware
- Validation في جميع الـ Controllers
- حماية إضافية في Controllers للتحقق من ownership

---

## 📝 Validation Rules

### Prescription
- `patient_id`: required, exists:users,id
- `image`: nullable, image, max:2048
- `notes`: nullable, string

### Appointment
- `doctor_id`: required, exists:users,id
- `datetime`: required, date, after:now

### Prescription Items
- `items`: required, array, min:1
- `items.*.drug_id`: required, exists:drugs,id
- `items.*.quantity`: required, integer, min:1
- `items.*.expected_date`: nullable, date, required_if:items.*.is_available,false

---

## 🗂️ Storage

صور الوصفات تُحفظ في:
```
storage/app/public/prescriptions/
```

تم ربط `public/storage` مع `storage/app/public`

---

## 📚 Models & Relationships

### User
- `prescriptionsAsPatient()` - وصفات كـ مريض
- `prescriptionsAsDoctor()` - وصفات كـ طبيب
- `appointmentsAsPatient()` - مواعيد كـ مريض
- `appointmentsAsDoctor()` - مواعيد كـ طبيب
- `notifications()` - الإشعارات

### Prescription
- `patient()` - المريض
- `doctor()` - الطبيب
- `items()` - عناصر الوصفة

### PrescriptionItem
- `prescription()` - الوصفة
- `drug()` - الدواء

---

## 🛠️ التطوير

### إضافة Migration جديد
```bash
php artisan make:migration create_table_name
```

### إضافة Controller جديد
```bash
php artisan make:controller ControllerName
```

### إضافة Model جديد
```bash
php artisan make:model ModelName -m
```

---

## 📞 الدعم

للمساعدة والدعم، يرجى التواصل مع فريق التطوير.

---

## 📄 الرخصة

هذا المشروع مرخص تحت MIT License.

---

## 🎉 شكراً

شكراً لاستخدامك نظام إدارة العيادات الطبية!
