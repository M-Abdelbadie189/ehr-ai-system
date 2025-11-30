# دليل حجز الأدوية (Drug Reservations) 🔔

## نظرة عامة
نظام حجز الأدوية يسمح للمرضى بحجز أدوية غير متوفرة في المخزون. عند وصول الدواء، يتم توزيعه بالترتيب (FIFO - First In First Out).

---

## 📋 المميزات

### 1. **المريض يحجز دواء غير متوفر**
- المريض يطلب دواء غير موجود في المخزون
- يتم إنشاء حجز (reservation) في قائمة الانتظار
- يتم إشعار الـ Admin تلقائياً

### 2. **الصيدلي يضيف مخزون**
- الصيدلي يضيف كمية جديدة من الدواء
- النظام يوزع الأدوية تلقائياً بالترتيب (FIFO)
- المرضى يتلقون إشعارات تلقائية عند توفر الدواء

### 3. **الصيدلي يرسل إشعارات**
- الصيدلي يمكنه إرسال إشعارات للمرضى أو الأطباء أو الـ Admin

---

## 🔐 الأدوار المطلوبة

| Endpoint | Role Required |
|----------|---------------|
| `POST /api/drug-reservations` | `patient` |
| `GET /api/drug-reservations/my` | `patient` |
| `GET /api/drug-reservations/pending` | `pharmacist`, `admin` |
| `DELETE /api/drug-reservations/{id}` | `patient` (own reservation) |
| `POST /api/notifications/send` | `pharmacist`, `admin` |
| `PUT /api/drugs/{id}` (with `add_stock`) | `pharmacist`, `admin` |

---

## 📝 أمثلة الاستخدام

### 1. المريض يحجز دواء غير متوفر

**Request:**
```http
POST /api/drug-reservations
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "drug_id": 1,
    "quantity": 5,
    "notes": "Urgent need"
}
```

**Response (201):**
```json
{
    "message": "Drug reservation created successfully. You will be notified when the drug becomes available.",
    "reservation": {
        "id": 1,
        "patient_id": 3,
        "drug_id": 1,
        "quantity": 5,
        "status": "pending",
        "priority": 1,
        "drug": {
            "id": 1,
            "name": "Paracetamol 500mg",
            "stock": 0
        },
        "patient": {
            "id": 3,
            "name": "Ahmed Patient"
        }
    },
    "position_in_queue": 1
}
```

---

### 2. المريض يرى حجوزاته

**Request:**
```http
GET /api/drug-reservations/my
Authorization: Bearer {patient_token}
```

**Response (200):**
```json
[
    {
        "id": 1,
        "patient_id": 3,
        "drug_id": 1,
        "quantity": 5,
        "status": "pending",
        "priority": 1,
        "drug": {
            "id": 1,
            "name": "Paracetamol 500mg",
            "stock": 0
        }
    }
]
```

---

### 3. الصيدلي يضيف مخزون (مع توزيع تلقائي)

**Request:**
```http
PUT /api/drugs/1
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "add_stock": 10
}
```

**Response (200):**
```json
{
    "message": "Drug updated successfully",
    "drug": {
        "id": 1,
        "name": "Paracetamol 500mg",
        "stock": 5,
        "description": "..."
    },
    "stock_added": 10,
    "fulfilled_reservations": [
        {
            "reservation_id": 1,
            "patient": "Ahmed Patient",
            "quantity": 5,
            "status": "fully_fulfilled"
        }
    ]
}
```

**ملاحظة:** إذا كان هناك 11 حاجز وتم إضافة 10 قطع، سيأخذ أول حاجز 5 قطع (إذا كان طلبه 5)، والباقي ينتظر.

---

### 4. الصيدلي يرى الحجوزات المعلقة

**Request:**
```http
GET /api/drug-reservations/pending?drug_id=1
Authorization: Bearer {pharmacist_token}
```

**Response (200):**
```json
[
    {
        "id": 1,
        "patient_id": 3,
        "drug_id": 1,
        "quantity": 5,
        "status": "pending",
        "priority": 1,
        "created_at": "2025-11-26T22:00:00.000000Z",
        "drug": {
            "id": 1,
            "name": "Paracetamol 500mg"
        },
        "patient": {
            "id": 3,
            "name": "Ahmed Patient"
        }
    }
]
```

---

### 5. الصيدلي يرسل إشعار

**Request:**
```http
POST /api/notifications/send
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "user_id": 3,
    "title": "Your prescription is ready",
    "body": "Please visit the pharmacy to collect your medication."
}
```

**Response (201):**
```json
{
    "message": "Notification sent successfully",
    "notification": {
        "id": 10,
        "user_id": 3,
        "title": "Your prescription is ready",
        "body": "Please visit the pharmacy to collect your medication.",
        "is_read": false,
        "created_at": "2025-11-26T22:00:00.000000Z"
    }
}
```

---

### 6. المريض يلغي حجز

**Request:**
```http
DELETE /api/drug-reservations/1
Authorization: Bearer {patient_token}
```

**Response (200):**
```json
{
    "message": "Reservation cancelled successfully",
    "reservation": {
        "id": 1,
        "status": "cancelled"
    }
}
```

---

## 🔄 سيناريو كامل: FIFO في العمل

### الخطوة 1: 3 مرضى يحجزون نفس الدواء

**Patient 1:**
```json
POST /api/drug-reservations
{
    "drug_id": 1,
    "quantity": 5
}
// Priority: 1
```

**Patient 2:**
```json
POST /api/drug-reservations
{
    "drug_id": 1,
    "quantity": 3
}
// Priority: 2
```

**Patient 3:**
```json
POST /api/drug-reservations
{
    "drug_id": 1,
    "quantity": 4
}
// Priority: 3
```

### الخطوة 2: الصيدلي يضيف 10 قطع

```json
PUT /api/drugs/1
{
    "add_stock": 10
}
```

### النتيجة:
- **Patient 1** (Priority 1): يحصل على 5 قطع ✅ (fully fulfilled)
- **Patient 2** (Priority 2): يحصل على 3 قطع ✅ (fully fulfilled)
- **Patient 3** (Priority 3): يحصل على 2 قطع ⚠️ (partially fulfilled - يبقى 2 في الانتظار)

**المخزون المتبقي:** 0

---

## 📊 حالات الحجز (Status)

- `pending`: في الانتظار
- `fulfilled`: تم الوفاء بالطلب
- `cancelled`: تم الإلغاء

---

## 🔔 الإشعارات التلقائية

1. **عند إنشاء حجز جديد:** Admin يتلقى إشعار
2. **عند توفر الدواء:** المريض يتلقى إشعار
3. **عند الوفاء الجزئي:** المريض يتلقى إشعار بالكمية المتاحة

---

## ⚠️ ملاحظات مهمة

1. **FIFO:** أول حاجز يأخذ أولاً (حسب `priority` و `created_at`)
2. **الوفاء الجزئي:** إذا لم تكف الكمية، يتم توزيع ما هو متاح
3. **تقليل المخزون:** عند توزيع الأدوية، يتم تقليل المخزون تلقائياً
4. **الإشعارات:** جميع الإشعارات تلقائية عند توفر الأدوية

---

## 🧪 اختبار سريع

1. Login كـ Patient
2. احجز دواء غير متوفر: `POST /api/drug-reservations`
3. Login كـ Pharmacist
4. أضف مخزون: `PUT /api/drugs/{id}` مع `add_stock`
5. تحقق من الإشعارات: `GET /api/notifications` (كـ Patient)

---

**تم! 🎉**

