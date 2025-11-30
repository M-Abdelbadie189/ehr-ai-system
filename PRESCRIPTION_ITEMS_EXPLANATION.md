# 📋 شرح Prescription Items Endpoint

## 🔍 `/api/prescriptions/{id}/items` - ماذا يفعل؟

---

## ✅ الإجابة: يعمل إضافة جديدة (Add) - لا يعدل

### كيف يعمل:

1. **كل مرة تضيف items** → يتم إنشاء **records جديدة**
2. **لا يعدل** الـ items الموجودة
3. **يمكن إضافة نفس الدواء** أكثر من مرة

---

## 📊 مثال عملي:

### الوضع الحالي في قاعدة البيانات:
```
Prescription #1 يحتوي على:
- Item ID 1: Paracetamol 500mg, Quantity: 10
- Item ID 2: Amoxicillin 250mg, Quantity: 5
```

### إذا أرسلت Request جديد:
```json
POST /api/prescriptions/1/items
{
    "items": [
        {
            "drug_id": 1,
            "quantity": 5
        }
    ]
}
```

### النتيجة:
```
Prescription #1 سيحتوي على:
- Item ID 1: Paracetamol 500mg, Quantity: 10 (موجود)
- Item ID 2: Amoxicillin 250mg, Quantity: 5 (موجود)
- Item ID 10: Paracetamol 500mg, Quantity: 5 (جديد) ← إضافة جديدة!
```

---

## ⚠️ ملاحظة مهمة:

- **لا يعدل** الـ items الموجودة
- **يعمل إضافة** items جديدة فقط
- يمكن أن يكون لديك **نفس الدواء** أكثر من مرة في نفس الوصفة

---

## 💡 إذا أردت تعديل Item موجود:

حالياً **لا يوجد endpoint** لتعديل item موجود. يجب:
1. **حذف** الـ item القديم (إذا أضفنا endpoint للحذف)
2. أو **إضافة** item جديد بالبيانات الصحيحة

---

## 📝 مثال من قاعدة البيانات الحالية:

من الـ output السابق، Prescription #1 يحتوي على:
- Item ID 1: Paracetamol 500mg, Quantity: 10
- Item ID 3: Paracetamol 500mg, Quantity: 22 ← نفس الدواء مرتين!
- Item ID 5: Paracetamol 500mg, Quantity: 92 ← نفس الدواء مرة ثالثة!

هذا يعني أن كل مرة تضيف items، يتم إضافة records جديدة.

---

## 🔧 إذا أردت تعديل Item موجود:

يمكنني إضافة endpoint لتعديل item موجود:
- `PUT /api/prescription-items/{id}` - لتعديل item
- `DELETE /api/prescription-items/{id}` - لحذف item

هل تريد إضافة هذه الـ endpoints؟

