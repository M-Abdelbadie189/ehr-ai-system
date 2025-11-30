# 🔐 دليل استخدام Token في Postman

## 📋 الخطوات بالتفصيل

---

## الخطوة 1: تسجيل الدخول (Login)

### في Postman:

1. **Method:** اختر `POST`
2. **URL:** `http://127.0.0.1:8000/api/login`
3. **Headers:** أضف:
   ```
   Content-Type: application/json
   ```
4. **Body:** اختر `raw` ثم `JSON`، والصق:
   ```json
   {
       "email": "doctor@example.com",
       "password": "password"
   }
   ```
5. اضغط **Send**

### Response المتوقع:
```json
{
    "message": "Login successful",
    "token": "1|abc123def456ghi789jkl012mno345pqr678stu901vwx234yz",
    "user": {
        "id": 1,
        "name": "Dr. Ahmed Mohamed",
        "email": "doctor@example.com",
        "role": "doctor"
    }
}
```

---

## الخطوة 2: حفظ الـ Token

### الطريقة 1: نسخ يدوي (الأسهل للمبتدئين)

1. من الـ Response، انسخ الـ token:
   ```
   1|abc123def456ghi789jkl012mno345pqr678stu901vwx234yz
   ```
2. احفظه في مكان آمن (مثل Notepad أو Postman Notes)

---

### الطريقة 2: استخدام Environment Variables (الأفضل)

#### أ. إنشاء Environment:

1. في Postman، اضغط على **Environments** (أعلى اليمين)
2. اضغط **+** لإنشاء Environment جديد
3. اسمه: `EHR System Local`
4. أضف Variable:
   - **Variable:** `token`
   - **Initial Value:** (اتركه فارغ)
   - **Current Value:** (اتركه فارغ)
5. اضغط **Save**

#### ب. حفظ Token تلقائياً:

1. في Login request، اذهب إلى **Tests** tab (تحت الـ URL)
2. الصق هذا الكود:
   ```javascript
   if (pm.response.code === 200) {
       var jsonData = pm.response.json();
       pm.environment.set("token", jsonData.token);
       console.log("Token saved:", jsonData.token);
   }
   ```
3. الآن عند Login، سيتم حفظ الـ token تلقائياً!

---

## الخطوة 3: استخدام الـ Token

### الطريقة 1: نسخ يدوي

1. في Request الجديد (مثل Create Prescription):
2. **Headers:** أضف:
   ```
   Authorization: Bearer 1|abc123def456ghi789jkl012mno345pqr678stu901vwx234yz
   ```
   (الصق الـ token الذي نسخته)

---

### الطريقة 2: استخدام Environment Variable

1. في Request الجديد:
2. **Headers:** أضف:
   ```
   Authorization: Bearer {{token}}
   ```
   (Postman سيستخدم الـ token المحفوظ تلقائياً!)

---

## 📝 مثال كامل: إنشاء وصفة

### الخطوة 1: Login

**Request:**
```
POST http://127.0.0.1:8000/api/login
Content-Type: application/json

{
    "email": "doctor@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "token": "1|abc123def456ghi789jkl012mno345pqr678stu901vwx234yz",
    ...
}
```

**انسخ الـ token:** `1|abc123def456ghi789jkl012mno345pqr678stu901vwx234yz`

---

### الخطوة 2: إنشاء وصفة

**Request:**
```
POST http://127.0.0.1:8000/api/prescriptions
```

**Headers:**
```
Authorization: Bearer 1|abc123def456ghi789jkl012mno345pqr678stu901vwx234yz
Content-Type: application/json
```

**Body (raw JSON):**
```json
{
    "patient_id": 1,
    "notes": "Take medicine twice daily"
}
```

**اضغط Send!**

---

## 🎯 خطوات تفصيلية في Postman

### 1. إنشاء Request جديد للـ Login:

1. اضغط **+** لإنشاء Request جديد
2. اسمه: `Login - Doctor`
3. Method: `POST`
4. URL: `http://127.0.0.1:8000/api/login`
5. **Headers Tab:**
   - Key: `Content-Type`
   - Value: `application/json`
6. **Body Tab:**
   - اختر `raw`
   - اختر `JSON` من القائمة
   - الصق:
     ```json
     {
         "email": "doctor@example.com",
         "password": "password"
     }
     ```
7. اضغط **Send**
8. انسخ الـ token من الـ Response

---

### 2. إنشاء Request جديد للـ Prescription:

1. اضغط **+** لإنشاء Request جديد
2. اسمه: `Create Prescription`
3. Method: `POST`
4. URL: `http://127.0.0.1:8000/api/prescriptions`
5. **Headers Tab:**
   - Key: `Authorization`
   - Value: `Bearer {الصق_الـ_token_هنا}`
   - مثال: `Bearer 1|abc123def456ghi789jkl012mno345pqr678stu901vwx234yz`
   
   - Key: `Content-Type`
   - Value: `application/json`
6. **Body Tab:**
   - اختر `raw`
   - اختر `JSON`
   - الصق:
     ```json
     {
         "patient_id": 1,
         "notes": "Take medicine twice daily"
     }
     ```
7. اضغط **Send**

---

## 🖼️ صورة توضيحية للـ Headers

```
┌─────────────────────────────────────────────────┐
│ Headers                                         │
├─────────────────────────────────────────────────┤
│ Key                    │ Value                  │
├────────────────────────┼────────────────────────┤
│ Authorization          │ Bearer 1|abc123...     │
│ Content-Type           │ application/json        │
└─────────────────────────────────────────────────┘
```

---

## ⚠️ ملاحظات مهمة

1. **Bearer مهم:** يجب كتابة `Bearer` قبل الـ token
2. **مسافة:** يجب وجود مسافة بين `Bearer` والـ token
3. **Token كامل:** انسخ الـ token كاملاً (يبدأ بـ `1|` أو `2|` إلخ)
4. **صالحية:** الـ token صالح حتى تسجيل الخروج

---

## 🔄 تحديث الـ Token

إذا حصلت على token جديد (بعد Login جديد):

1. انسخ الـ token الجديد
2. استبدل الـ token القديم في Headers
3. أو إذا استخدمت Environment Variables، سيتم التحديث تلقائياً

---

## 💡 نصيحة: استخدام Collection Variables

### إنشاء Collection:

1. اضغط **New** → **Collection**
2. اسمه: `EHR System API`
3. في Collection Settings → Variables:
   - Variable: `base_url`
   - Value: `http://127.0.0.1:8000/api`
   - Variable: `token`
   - Value: (اتركه فارغ)

### استخدام في Requests:

- URL: `{{base_url}}/login`
- Authorization: `Bearer {{token}}`

---

## 📸 مثال عملي كامل

### Request 1: Login
```
POST {{base_url}}/login
Content-Type: application/json

{
    "email": "doctor@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "token": "1|xyz789..."
}
```

---

### Request 2: Create Prescription
```
POST {{base_url}}/prescriptions
Authorization: Bearer {{token}}
Content-Type: application/json

{
    "patient_id": 1,
    "notes": "Test prescription"
}
```

---

## ✅ Checklist

- [ ] عملت Login وحصلت على token
- [ ] نسخت الـ token
- [ ] أضفت Header: `Authorization: Bearer {token}`
- [ ] أضفت Header: `Content-Type: application/json`
- [ ] أرسلت الـ Request

---

**تم إنشاء هذا الملف بواسطة AI Assistant**  
**آخر تحديث: 2025-01-01**

