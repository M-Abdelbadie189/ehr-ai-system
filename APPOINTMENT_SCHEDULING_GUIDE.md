# دليل جدولة المواعيد (Appointment Scheduling) 📅

## نظرة عامة
نظام جدولة المواعيد يسمح للدكتور والـ Admin بتحديد عدد المواعيد المتاحة لكل يوم. عند حجز موعد، إذا كان اليوم مليان، النظام يبحث تلقائياً عن أول يوم متاح.

---

## 📋 المميزات

### 1. **الدكتور يحدد عدد المواعيد المتاحة**
- الدكتور أو الـ Admin يحدد عدد المواعيد لكل يوم (مثلاً 10 مواعيد)
- يمكن تحديد وقت البداية والنهاية ومدة الموعد

### 2. **حجز تلقائي ذكي**
- المريض يحجز موعد
- إذا اليوم مليان، النظام يبحث تلقائياً عن أول يوم متاح
- إذا لم يحدد المريض تاريخ، النظام يجد أول موعد متاح

### 3. **الـ Admin يمكنه عمل أي شيء**
- الـ Admin يمكنه إدارة جدول أي دكتور
- يمكنه إنشاء/تعديل/حذف الجداول

---

## 🔐 الأدوار المطلوبة

| Endpoint | Role Required |
|----------|---------------|
| `POST /api/doctor-schedules` | `doctor`, `admin` |
| `GET /api/doctor-schedules` | Any authenticated |
| `GET /api/doctor-schedules/available-slots` | Any authenticated |
| `DELETE /api/doctor-schedules/{id}` | `doctor` (own), `admin` |
| `POST /api/appointments` | `patient` |

---

## 📝 أمثلة الاستخدام

### 1. الدكتور يحدد جدول (10 مواعيد في اليوم)

**Request:**
```http
POST /api/doctor-schedules
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "date": "2025-11-27",
    "max_appointments": 10,
    "start_time": "09:00",
    "end_time": "17:00",
    "appointment_duration": 30,
    "is_available": true
}
```

**Response (201):**
```json
{
    "message": "Schedule created/updated successfully",
    "schedule": {
        "id": 1,
        "doctor_id": 2,
        "date": "2025-11-27",
        "max_appointments": 10,
        "start_time": "09:00:00",
        "end_time": "17:00:00",
        "appointment_duration": 30,
        "is_available": true
    },
    "available_slots": 10
}
```

**ملاحظة:** إذا كان الدكتور يحدد جدول لنفسه، يمكنه استخدام `doctor_id` الخاص به. الـ Admin يمكنه تحديد جدول لأي دكتور.

---

### 2. المريض يحجز موعد (مع تاريخ محدد)

**Request:**
```http
POST /api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "datetime": "2025-11-27 10:00:00"
}
```

**Response (201):**
```json
{
    "message": "Appointment booked successfully",
    "appointment": {
        "id": 1,
        "doctor_id": 2,
        "patient_id": 3,
        "datetime": "2025-11-27 10:00:00",
        "status": "booked"
    }
}
```

---

### 3. المريض يحجز موعد (بدون تاريخ - تلقائي)

**Request:**
```http
POST /api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2
}
```

**Response (201):**
```json
{
    "message": "Appointment booked successfully. The system automatically found the next available slot.",
    "auto_scheduled": true,
    "appointment": {
        "id": 2,
        "doctor_id": 2,
        "patient_id": 3,
        "datetime": "2025-11-27 09:00:00",
        "status": "booked"
    }
}
```

**ملاحظة:** إذا كان اليوم المحدد مليان، النظام يبحث تلقائياً عن أول يوم متاح.

---

### 4. المريض يحجز موعد (مع تاريخ مفضل)

**Request:**
```http
POST /api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "preferred_date": "2025-11-28"
}
```

**Response (201):**
```json
{
    "message": "Appointment booked successfully. The system automatically found the next available slot.",
    "auto_scheduled": true,
    "appointment": {
        "id": 3,
        "doctor_id": 2,
        "patient_id": 3,
        "datetime": "2025-11-28 09:00:00",
        "status": "booked"
    }
}
```

**ملاحظة:** إذا كان التاريخ المفضل مليان، النظام يبحث عن أول يوم متاح بعد هذا التاريخ.

---

### 5. التحقق من المواعيد المتاحة

**Request:**
```http
GET /api/doctor-schedules/available-slots?doctor_id=2&date=2025-11-27
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "doctor_id": 2,
    "doctor_name": "Dr. Ahmed Mohamed",
    "date": "2025-11-27",
    "max_appointments": 10,
    "booked_count": 3,
    "available_slots": 7,
    "is_available": true
}
```

---

### 6. عرض جميع الجداول

**Request:**
```http
GET /api/doctor-schedules?doctor_id=2
Authorization: Bearer {token}
```

**Response (200):**
```json
[
    {
        "id": 1,
        "doctor_id": 2,
        "doctor_name": "Dr. Ahmed Mohamed",
        "date": "2025-11-27",
        "max_appointments": 10,
        "booked_count": 3,
        "available_slots": 7,
        "start_time": "09:00:00",
        "end_time": "17:00:00",
        "appointment_duration": 30,
        "is_available": true
    },
    {
        "id": 2,
        "doctor_id": 2,
        "doctor_name": "Dr. Ahmed Mohamed",
        "date": "2025-11-28",
        "max_appointments": 10,
        "booked_count": 0,
        "available_slots": 10,
        "start_time": "09:00:00",
        "end_time": "17:00:00",
        "appointment_duration": 30,
        "is_available": true
    }
]
```

---

### 7. الـ Admin يحدد جدول لأي دكتور

**Request:**
```http
POST /api/doctor-schedules
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "doctor_id": 5,
    "date": "2025-11-27",
    "max_appointments": 15,
    "start_time": "08:00",
    "end_time": "18:00",
    "appointment_duration": 45
}
```

**Response (201):**
```json
{
    "message": "Schedule created/updated successfully",
    "schedule": {
        "id": 3,
        "doctor_id": 5,
        "date": "2025-11-27",
        "max_appointments": 15,
        "start_time": "08:00:00",
        "end_time": "18:00:00",
        "appointment_duration": 45,
        "is_available": true
    },
    "available_slots": 15
}
```

---

### 8. حذف جدول

**Request:**
```http
DELETE /api/doctor-schedules/1
Authorization: Bearer {doctor_token}
```

**Response (200):**
```json
{
    "message": "Schedule deleted successfully"
}
```

**ملاحظة:** الدكتور يمكنه حذف جدوله فقط. الـ Admin يمكنه حذف أي جدول.

---

## 🔄 سيناريو كامل: جدولة تلقائية

### الخطوة 1: الدكتور يحدد جدول (10 مواعيد)

```json
POST /api/doctor-schedules
{
    "doctor_id": 2,
    "date": "2025-11-27",
    "max_appointments": 10
}
```

### الخطوة 2: 10 مرضى يحجزون في نفس اليوم

```json
POST /api/appointments
{
    "doctor_id": 2,
    "datetime": "2025-11-27 09:00:00"
}
// ... 9 مواعيد أخرى
```

### الخطوة 3: المريض الحادي عشر يحجز

```json
POST /api/appointments
{
    "doctor_id": 2,
    "preferred_date": "2025-11-27"
}
```

**النتيجة:**
- اليوم مليان (10/10)
- النظام يبحث تلقائياً عن أول يوم متاح
- يتم الحجز في `2025-11-28 09:00:00` (اليوم التالي)

**Response:**
```json
{
    "message": "Appointment booked successfully. The system automatically found the next available slot.",
    "auto_scheduled": true,
    "appointment": {
        "datetime": "2025-11-28 09:00:00"
    }
}
```

---

## ⚙️ الإعدادات الافتراضية

إذا لم يتم تحديد جدول لليوم:
- **max_appointments**: 10 مواعيد
- **start_time**: 09:00
- **end_time**: 17:00
- **appointment_duration**: 30 دقيقة
- **is_available**: true

---

## 🔍 منطق البحث عن الموعد

1. **إذا تم تحديد datetime:**
   - يتحقق من توفر اليوم
   - إذا مليان، يبحث عن أول يوم متاح بعد هذا التاريخ

2. **إذا لم يتم تحديد datetime:**
   - يبحث من اليوم الحالي
   - يبحث حتى 30 يوم قادم
   - يجد أول slot متاح

3. **إذا تم تحديد preferred_date:**
   - يبدأ البحث من هذا التاريخ
   - إذا مليان، يبحث عن أول يوم متاح بعد هذا التاريخ

---

## ⚠️ ملاحظات مهمة

1. **الدكتور يمكنه إدارة جدوله فقط**
   - لا يمكنه تحديد جدول لدكتور آخر
   - يمكنه حذف/تعديل جدوله فقط

2. **الـ Admin يمكنه عمل أي شيء**
   - يمكنه إدارة جدول أي دكتور
   - يمكنه إنشاء/تعديل/حذف أي جدول

3. **الجدولة التلقائية**
   - إذا اليوم مليان، النظام يبحث تلقائياً
   - يبحث حتى 30 يوم قادم
   - إذا لم يجد، يرجع خطأ

4. **إنشاء الجدول تلقائياً**
   - إذا لم يوجد جدول لليوم، يتم إنشاؤه تلقائياً بالإعدادات الافتراضية

---

## 🧪 اختبار سريع

1. Login كـ Doctor
2. حدد جدول: `POST /api/doctor-schedules`
3. Login كـ Patient
4. احجز موعد: `POST /api/appointments`
5. احجز 10 مواعيد في نفس اليوم
6. احجز موعد آخر (سيتم تلقائياً لليوم التالي)

---

**تم! 🎉**

