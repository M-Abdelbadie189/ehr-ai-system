# دليل استخدام API - Prescriptions

## إنشاء وصفة طبية (Create Prescription)

### Endpoint
```
POST /api/prescriptions
```

### Authentication
يجب تسجيل الدخول أولاً والحصول على token:
```
POST /api/login
{
    "email": "doctor@example.com",
    "password": "password"
}
```

### Headers المطلوبة
```
Authorization: Bearer {your_token}
Content-Type: application/json
```

### البيانات المطلوبة

#### ✅ الحقول المطلوبة:
- `patient_id` (required): رقم المريض (يجب أن يكون موجود في قاعدة البيانات وله role = "patient")

#### ✅ الحقول الاختيارية:
- `notes` (optional): ملاحظات نصية (حد أقصى 1000 حرف)
- `image` (optional): صورة الوصفة (ملف - يجب رفعه كـ file upload)

### ❌ الحقول التي لا يجب إرسالها (سيتم تجاهلها):
- `doctor_id` - يتم أخذه تلقائياً من المستخدم المسجل دخول
- `image_path` - لا ترسل كنص، استخدم `image` لرفع ملف
- `status` - يتم تعيينه تلقائياً كـ "new"

---

## أمثلة على الاستخدام

### مثال 1: إنشاء وصفة بدون صورة
```json
POST /api/prescriptions
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
Content-Type: application/json

{
    "patient_id": 1,
    "notes": "Take the medicine after meals"
}
```

**Response (201):**
```json
{
    "message": "Prescription created successfully",
    "prescription": {
        "id": 1,
        "patient_id": 1,
        "doctor_id": 2,
        "image_path": null,
        "notes": "Take the medicine after meals",
        "status": "new",
        "created_at": "2025-01-01T00:00:00.000000Z",
        "updated_at": "2025-01-01T00:00:00.000000Z",
        "patient": {
            "id": 1,
            "name": "Patient Name",
            "email": "patient@example.com"
        },
        "doctor": {
            "id": 2,
            "name": "Doctor Name",
            "email": "doctor@example.com"
        }
    }
}
```

---

### مثال 2: إنشاء وصفة مع صورة

**في Postman:**
- Method: POST
- URL: `http://127.0.0.1:8000/api/prescriptions`
- Headers:
  - `Authorization: Bearer {your_token}`
- Body: اختر `form-data` (ليس raw JSON)
- أضف:
  - `patient_id`: 1 (Text)
  - `notes`: "Take the medicine after meals" (Text)
  - `image`: اختر ملف صورة (File)

**Response (201):**
```json
{
    "message": "Prescription created successfully",
    "prescription": {
        "id": 2,
        "patient_id": 1,
        "doctor_id": 2,
        "image_path": "prescriptions/xxxxxxxxxxxx.jpg",
        "notes": "Take the medicine after meals",
        "status": "new",
        ...
    }
}
```

---

### مثال 3: إرسال بيانات خاطئة (مع warnings)

**Request:**
```json
{
    "patient_id": 1,
    "doctor_id": 2,
    "image_path": "prescription_image.jpg",
    "notes": "Take the medicine after meals",
    "status": "new"
}
```

**Response (201) - مع warnings:**
```json
{
    "message": "Prescription created successfully",
    "warnings": [
        "doctor_id is ignored. It is automatically set from the authenticated user.",
        "image_path is ignored. Use \"image\" field to upload a file instead.",
        "status is ignored. It is automatically set to \"new\"."
    ],
    "prescription": {
        ...
    }
}
```

---

## الأخطاء الشائعة

### 1. خطأ 401 - Unauthenticated
**السبب:** لم تقم بتسجيل الدخول أو الـ token غير صحيح

**الحل:**
```http
POST /api/login
{
    "email": "doctor@example.com",
    "password": "password"
}
```

ثم استخدم الـ token في Header:
```
Authorization: Bearer {token}
```

---

### 2. خطأ 403 - Only doctors can create prescriptions
**السبب:** المستخدم المسجل دخول ليس doctor

**الحل:** تأكد من أن المستخدم له role = "doctor"

---

### 3. خطأ 404 - Patient not found
**السبب:** `patient_id` غير موجود في قاعدة البيانات

**الحل:** تأكد من أن المريض موجود وأن الـ ID صحيح

---

### 4. خطأ 422 - Invalid patient. User must have patient role
**السبب:** المستخدم المحدد ليس له role = "patient"

**الحل:** تأكد من أن المستخدم له role = "patient"

---

### 5. خطأ 422 - Validation failed
**السبب:** البيانات المرسلة غير صحيحة

**مثال:**
```json
{
    "errors": {
        "patient_id": ["The patient id field is required."]
    }
}
```

---

## ملاحظات مهمة

1. **doctor_id**: لا ترسله - يتم أخذه تلقائياً من المستخدم المسجل دخول
2. **image_path**: لا ترسله كنص - استخدم `image` لرفع ملف
3. **status**: لا ترسله - يتم تعيينه تلقائياً كـ "new"
4. **رفع الصور**: استخدم `form-data` في Postman، ليس `raw JSON`
5. **Authentication**: جميع الـ routes تحتاج token (ما عدا login و register)

---

## مثال كامل في Postman

### الخطوة 1: تسجيل الدخول
```
POST http://127.0.0.1:8000/api/login
Content-Type: application/json

{
    "email": "doctor@example.com",
    "password": "password"
}
```

**احفظ الـ token من الـ response**

---

### الخطوة 2: إنشاء وصفة
```
POST http://127.0.0.1:8000/api/prescriptions
Authorization: Bearer {paste_token_here}
Content-Type: application/json

{
    "patient_id": 1,
    "notes": "Take the medicine after meals"
}
```

---

## استخدام cURL

### تسجيل الدخول:
```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "doctor@example.com",
    "password": "password"
  }'
```

### إنشاء وصفة:
```bash
curl -X POST http://127.0.0.1:8000/api/prescriptions \
  -H "Authorization: Bearer {your_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "patient_id": 1,
    "notes": "Take the medicine after meals"
  }'
```

### إنشاء وصفة مع صورة:
```bash
curl -X POST http://127.0.0.1:8000/api/prescriptions \
  -H "Authorization: Bearer {your_token}" \
  -F "patient_id=1" \
  -F "notes=Take the medicine after meals" \
  -F "image=@/path/to/image.jpg"
```

