# 📋 متطلبات الـ API Endpoints

## 🔐 Authentication & Authorization Requirements

---

## ✅ Endpoints العامة (لا تحتاج Authentication)

### 1. Register (تسجيل مستخدم جديد)
- **Authentication:** ❌ لا يحتاج
- **Role:** ❌ لا يحتاج
- **URL:** `POST /api/register`
- **ملاحظة:** يمكن لأي شخص التسجيل

### 2. Login (تسجيل الدخول)
- **Authentication:** ❌ لا يحتاج
- **Role:** ❌ لا يحتاج
- **URL:** `POST /api/login`
- **ملاحظة:** يمكن لأي مستخدم تسجيل الدخول

---

## 🔒 Endpoints محمية (تحتاج Authentication)

جميع الـ endpoints التالية تحتاج:
- ✅ **Authentication:** نعم (يجب تسجيل الدخول أولاً)
- **Header:** `Authorization: Bearer {token}`

---

## 📝 Prescriptions (الوصفات الطبية)

### 1. إنشاء وصفة (Create Prescription)
- **Authentication:** ✅ نعم
- **Role:** 👨‍⚕️ **Doctor فقط**
- **URL:** `POST /api/prescriptions`
- **Headers:**
  ```
  Authorization: Bearer {doctor_token}
  Content-Type: application/json
  ```
- **Body:**
  ```json
  {
      "patient_id": 1,
      "notes": "Take medicine twice daily"
  }
  ```
- **ملاحظة:** فقط Doctor يمكنه إنشاء وصفة

---

### 2. عرض جميع الوصفات (Get All Prescriptions)
- **Authentication:** ✅ نعم
- **Role:** 👤 **أي مستخدم مسجل دخول**
- **URL:** `GET /api/prescriptions`
- **Headers:**
  ```
  Authorization: Bearer {any_token}
  ```
- **ملاحظة:** 
  - Doctor يرى وصفاته فقط
  - Patient يرى وصفاته فقط
  - Admin يرى كل شيء

---

### 3. عرض وصفة محددة (Get Prescription by ID)
- **Authentication:** ✅ نعم
- **Role:** 👤 **أي مستخدم مسجل دخول**
- **URL:** `GET /api/prescriptions/{id}`
- **Headers:**
  ```
  Authorization: Bearer {any_token}
  ```
- **ملاحظة:** 
  - يمكن للـ Doctor الذي أنشأها رؤيتها
  - يمكن للـ Patient الذي هي له رؤيتها
  - Admin يمكنه رؤية أي وصفة

---

### 4. تحديث وصفة (Update Prescription)
- **Authentication:** ✅ نعم
- **Role:** 👨‍⚕️ **Doctor فقط** (الذي أنشأها) أو Admin
- **URL:** `PUT /api/prescriptions/{id}`
- **Headers:**
  ```
  Authorization: Bearer {doctor_token}
  Content-Type: application/json
  ```
- **Body:**
  ```json
  {
      "status": "in_progress",
      "notes": "Updated notes"
  }
  ```
- **ملاحظة:** فقط Doctor الذي أنشأ الوصفة يمكنه تحديثها

---

### 5. حذف وصفة (Delete Prescription)
- **Authentication:** ✅ نعم
- **Role:** 👨‍⚕️ **Doctor فقط** (الذي أنشأها) أو Admin
- **URL:** `DELETE /api/prescriptions/{id}`
- **Headers:**
  ```
  Authorization: Bearer {doctor_token}
  ```
- **ملاحظة:** فقط Doctor الذي أنشأ الوصفة يمكنه حذفها

---

## 💊 Prescription Items (عناصر الوصفة)

### 1. إضافة عناصر للوصفة (Add Items)
- **Authentication:** ✅ نعم
- **Role:** 💊 **Pharmacist فقط**
- **URL:** `POST /api/prescriptions/{id}/items`
- **Headers:**
  ```
  Authorization: Bearer {pharmacist_token}
  Content-Type: application/json
  ```
- **Body:**
  ```json
  {
      "items": [
          {
              "drug_id": 1,
              "quantity": 10
          }
      ]
  }
  ```
- **ملاحظة:** فقط Pharmacist يمكنه إضافة عناصر

---

### 2. تحديث حالة العنصر (Mark Item Available)
- **Authentication:** ✅ نعم
- **Role:** 💊 **Pharmacist فقط**
- **URL:** `PATCH /api/prescription-items/{id}`
- **Headers:**
  ```
  Authorization: Bearer {pharmacist_token}
  ```
- **ملاحظة:** فقط Pharmacist يمكنه تحديث حالة العنصر

---

## 📅 Appointments (المواعيد)

### 1. حجز موعد (Book Appointment)
- **Authentication:** ✅ نعم
- **Role:** 👤 **Patient فقط**
- **URL:** `POST /api/appointments`
- **Headers:**
  ```
  Authorization: Bearer {patient_token}
  Content-Type: application/json
  ```
- **Body:**
  ```json
  {
      "doctor_id": 2,
      "datetime": "2025-12-15 14:30:00"
  }
  ```
- **ملاحظة:** فقط Patient يمكنه حجز موعد

---

### 2. عرض مواعيد المريض (Get My Appointments)
- **Authentication:** ✅ نعم
- **Role:** 👤 **أي مستخدم مسجل دخول**
- **URL:** `GET /api/appointments/my`
- **Headers:**
  ```
  Authorization: Bearer {any_token}
  ```
- **ملاحظة:** يعرض مواعيد المستخدم الحالي

---

### 3. عرض مواعيد الطبيب (Get Doctor Appointments)
- **Authentication:** ✅ نعم
- **Role:** 👨‍⚕️ **Doctor فقط**
- **URL:** `GET /api/appointments/doctor`
- **Headers:**
  ```
  Authorization: Bearer {doctor_token}
  ```
- **ملاحظة:** فقط Doctor يمكنه رؤية مواعيده

---

## 🔔 Notifications (الإشعارات)

### 1. عرض الإشعارات (Get Notifications)
- **Authentication:** ✅ نعم
- **Role:** 👤 **أي مستخدم مسجل دخول**
- **URL:** `GET /api/notifications`
- **Headers:**
  ```
  Authorization: Bearer {any_token}
  ```
- **ملاحظة:** يعرض إشعارات المستخدم الحالي فقط

---

### 2. تحديد إشعار كمقروء (Mark as Read)
- **Authentication:** ✅ نعم
- **Role:** 👤 **أي مستخدم مسجل دخول**
- **URL:** `PATCH /api/notifications/{id}/read`
- **Headers:**
  ```
  Authorization: Bearer {any_token}
  ```
- **ملاحظة:** يمكن للمستخدم تحديد إشعاراته فقط

---

## 👑 Admin (الإدارة)

جميع الـ Admin endpoints تحتاج:
- **Authentication:** ✅ نعم
- **Role:** 👑 **Admin فقط**

---

### 1. عرض جميع المستخدمين (Get All Users)
- **URL:** `GET /api/admin/users`
- **Headers:**
  ```
  Authorization: Bearer {admin_token}
  ```

---

### 2. عرض تفاصيل مستخدم (Get User Details)
- **URL:** `GET /api/admin/users/{id}`
- **Headers:**
  ```
  Authorization: Bearer {admin_token}
  ```

---

### 3. جعل مستخدم Admin (Make User Admin)
- **URL:** `POST /api/admin/users/{id}/make-admin`
- **Headers:**
  ```
  Authorization: Bearer {admin_token}
  ```

---

### 4. إلغاء Admin من مستخدم (Remove Admin)
- **URL:** `POST /api/admin/users/{id}/remove-admin`
- **Headers:**
  ```
  Authorization: Bearer {admin_token}
  ```

---

## 🔐 Auth Endpoints (المصادقة)

### 1. Logout (تسجيل الخروج)
- **Authentication:** ✅ نعم
- **Role:** 👤 **أي مستخدم مسجل دخول**
- **URL:** `POST /api/logout`
- **Headers:**
  ```
  Authorization: Bearer {any_token}
  ```

---

### 2. Me (معلومات المستخدم الحالي)
- **Authentication:** ✅ نعم
- **Role:** 👤 **أي مستخدم مسجل دخول**
- **URL:** `GET /api/me`
- **Headers:**
  ```
  Authorization: Bearer {any_token}
  ```

---

## 📊 ملخص سريع

| Endpoint | Authentication | Role المطلوب |
|----------|---------------|--------------|
| `POST /api/register` | ❌ | ❌ |
| `POST /api/login` | ❌ | ❌ |
| `POST /api/prescriptions` | ✅ | 👨‍⚕️ Doctor |
| `GET /api/prescriptions` | ✅ | 👤 Any |
| `PUT /api/prescriptions/{id}` | ✅ | 👨‍⚕️ Doctor |
| `DELETE /api/prescriptions/{id}` | ✅ | 👨‍⚕️ Doctor |
| `POST /api/prescriptions/{id}/items` | ✅ | 💊 Pharmacist |
| `PATCH /api/prescription-items/{id}` | ✅ | 💊 Pharmacist |
| `POST /api/appointments` | ✅ | 👤 Patient |
| `GET /api/appointments/my` | ✅ | 👤 Any |
| `GET /api/appointments/doctor` | ✅ | 👨‍⚕️ Doctor |
| `GET /api/notifications` | ✅ | 👤 Any |
| `PATCH /api/notifications/{id}/read` | ✅ | 👤 Any |
| `GET /api/admin/users` | ✅ | 👑 Admin |
| `POST /api/admin/users/{id}/make-admin` | ✅ | 👑 Admin |
| `POST /api/logout` | ✅ | 👤 Any |
| `GET /api/me` | ✅ | 👤 Any |

---

## 🎯 خطوات الاختبار

### 1. اختبار Prescriptions (يحتاج Doctor)

**الخطوة 1:** تسجيل الدخول كـ Doctor
```
POST /api/login
{
    "email": "doctor@example.com",
    "password": "password"
}
```
**احفظ:** `doctor_token`

**الخطوة 2:** إنشاء وصفة
```
POST /api/prescriptions
Authorization: Bearer {doctor_token}
{
    "patient_id": 1,
    "notes": "Test prescription"
}
```

---

### 2. اختبار Prescription Items (يحتاج Pharmacist)

**الخطوة 1:** تسجيل الدخول كـ Pharmacist
```
POST /api/login
{
    "email": "pharmacist@example.com",
    "password": "password"
}
```
**احفظ:** `pharmacist_token`

**الخطوة 2:** إضافة عناصر
```
POST /api/prescriptions/1/items
Authorization: Bearer {pharmacist_token}
{
    "items": [
        {
            "drug_id": 1,
            "quantity": 10
        }
    ]
}
```

---

### 3. اختبار Appointments (يحتاج Patient)

**الخطوة 1:** تسجيل الدخول كـ Patient
```
POST /api/login
{
    "email": "patient@example.com",
    "password": "password"
}
```
**احفظ:** `patient_token`

**الخطوة 2:** حجز موعد
```
POST /api/appointments
Authorization: Bearer {patient_token}
{
    "doctor_id": 2,
    "datetime": "2025-12-15 14:30:00"
}
```

---

### 4. اختبار Admin (يحتاج Admin)

**الخطوة 1:** تسجيل الدخول كـ Admin
```
POST /api/login
{
    "email": "admin@ehr-system.com",
    "password": "admin123456"
}
```
**احفظ:** `admin_token`

**الخطوة 2:** عرض جميع المستخدمين
```
GET /api/admin/users
Authorization: Bearer {admin_token}
```

---

## ⚠️ ملاحظات مهمة

1. **جميع الـ endpoints (ما عدا login و register) تحتاج token**
2. **Role محدد:** بعض الـ endpoints تحتاج role محدد (Doctor, Patient, Pharmacist, Admin)
3. **Ownership:** بعض الـ endpoints تحتاج أن تكون صاحب المورد (مثل Doctor يمكنه تحديث وصفاته فقط)
4. **Admin:** يمكنه الوصول لكل شيء

---

## 🚀 نصيحة للاختبار

1. ابدأ دائماً بـ **Login** للحصول على token
2. استخدم الـ **token الصحيح** للـ role المطلوب
3. احفظ الـ **IDs** من الـ responses لاستخدامها في الطلبات التالية
4. استخدم **Environment Variables** في Postman لتسهيل الاختبار

---

**تم إنشاء هذا الملف بواسطة AI Assistant**  
**آخر تحديث: 2025-01-01**

