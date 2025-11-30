# 🧪 سيناريوهات الاختبار الكاملة

## 📋 جدول المحتويات
1. [Authentication](#1-authentication)
2. [Drugs](#2-drugs)
3. [Prescriptions](#3-prescriptions)
4. [Prescription Items](#4-prescription-items)
5. [Appointments](#5-appointments)
6. [Notifications](#6-notifications)
7. [Admin](#7-admin)
8. [Drug Reservations](#8-drug-reservations)
9. [Doctor Schedules](#9-doctor-schedules)

---

## 1. Authentication

### 1.1 Login - Admin
```
POST http://127.0.0.1:8000/api/login
Content-Type: application/json

{
    "email": "admin@ehr-system.com",
    "password": "admin123456"
}
```
**Expected:** 200, token + user data

---

### 1.2 Login - Doctor
```
POST http://127.0.0.1:8000/api/login
Content-Type: application/json

{
    "email": "doctor@example.com",
    "password": "password"
}
```
**Expected:** 200, token + user data

---

### 1.3 Login - Patient
```
POST http://127.0.0.1:8000/api/login
Content-Type: application/json

{
    "email": "patient@example.com",
    "password": "password"
}
```
**Expected:** 200, token + user data

---

### 1.4 Login - Pharmacist
```
POST http://127.0.0.1:8000/api/login
Content-Type: application/json

{
    "email": "pharmacist@example.com",
    "password": "password"
}
```
**Expected:** 200, token + user data

---

### 1.5 Register - New Patient
```
POST http://127.0.0.1:8000/api/register
Content-Type: application/json

{
    "name": "New Patient",
    "email": "newpatient@test.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "patient"
}
```
**Expected:** 201, token + user data

---

### 1.6 Register - New Doctor
```
POST http://127.0.0.1:8000/api/register
Content-Type: application/json

{
    "name": "New Doctor",
    "email": "newdoctor@test.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "doctor"
}
```
**Expected:** 201, token + user data

---

### 1.7 Me (Get Current User)
```
GET http://127.0.0.1:8000/api/me
Authorization: Bearer {token}
```
**Expected:** 200, user data

---

### 1.8 Logout
```
POST http://127.0.0.1:8000/api/logout
Authorization: Bearer {token}
```
**Expected:** 200, success message

---

## 2. Drugs

### 2.1 Get All Drugs
```
GET http://127.0.0.1:8000/api/drugs
Authorization: Bearer {any_token}
```
**Expected:** 200, array of drugs

---

### 2.2 Get Drug by ID
```
GET http://127.0.0.1:8000/api/drugs/1
Authorization: Bearer {any_token}
```
**Expected:** 200, drug data

---

### 2.3 Create Drug (Pharmacist)
```
POST http://127.0.0.1:8000/api/drugs
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "name": "New Drug",
    "stock": 100,
    "description": "Drug description"
}
```
**Expected:** 201, drug created

---

### 2.4 Create Drug (Admin)
```
POST http://127.0.0.1:8000/api/drugs
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "name": "Admin Drug",
    "stock": 50,
    "description": "Created by admin"
}
```
**Expected:** 201, drug created

---

### 2.5 Update Drug Stock
```
PUT http://127.0.0.1:8000/api/drugs/1
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "stock": 200
}
```
**Expected:** 200, drug updated

---

### 2.6 Update Drug Name
```
PUT http://127.0.0.1:8000/api/drugs/1
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "name": "Updated Drug Name"
}
```
**Expected:** 200, drug updated

---

### 2.7 Delete Drug (Admin Only)
```
DELETE http://127.0.0.1:8000/api/drugs/1
Authorization: Bearer {admin_token}
```
**Expected:** 200, success message

---
##monnnnnnnnnnnnnnnnnnnnnnnntaser


## 3. Prescriptions

### 3.1 Create Prescription (Doctor)
```
POST http://127.0.0.1:8000/api/prescriptions
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
    "patient_id": 3,
    "notes": "Take medicine twice daily"
}
```
**Expected:** 201, prescription created

---

### 3.2 Create Prescription with Image
```
POST http://127.0.0.1:8000/api/prescriptions
Authorization: Bearer {doctor_token}
Content-Type: multipart/form-data

patient_id: 3
notes: Test prescription
image: [select file]
```
**Expected:** 201, prescription with image_path

---

### 3.3 Get All Prescriptions (Doctor)
```
GET http://127.0.0.1:8000/api/prescriptions
Authorization: Bearer {doctor_token}
```
**Expected:** 200, doctor's prescriptions

---

### 3.4 Get All Prescriptions (Patient)
```
GET http://127.0.0.1:8000/api/prescriptions
Authorization: Bearer {patient_token}
```
**Expected:** 200, patient's prescriptions

---

### 3.5 Get Prescription by ID
```
GET http://127.0.0.1:8000/api/prescriptions/1
Authorization: Bearer {doctor_token}
```
**Expected:** 200, prescription details with items

---

### 3.6 Update Prescription Status
```
PUT http://127.0.0.1:8000/api/prescriptions/1
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
    "status": "completed"
}
```
**Expected:** 200, prescription updated

---

### 3.7 Update Prescription Notes
```
PUT http://127.0.0.1:8000/api/prescriptions/1
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
    "notes": "Updated notes"
}
```
**Expected:** 200, prescription updated

---

### 3.8 Delete Prescription
```
DELETE http://127.0.0.1:8000/api/prescriptions/1
Authorization: Bearer {doctor_token}
```
**Expected:** 200, success message

---

## 4. Prescription Items

### 4.1 Add Items - Available Drugs
```
POST http://127.0.0.1:8000/api/prescriptions/1/items
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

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
**Expected:** 201, items created with is_available: true

---

### 4.2 Add Items - Unavailable Drug (with expected_date)
```
POST http://127.0.0.1:8000/api/prescriptions/1/items
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "items": [
        {
            "drug_id": 4,
            "quantity": 10,
            "expected_date": "2025-12-15"
        }
    ]
}
```
**Expected:** 201, item created with is_available: false

---

### 4.3 Add Items - Unavailable Drug (without expected_date) - Should Fail
```
POST http://127.0.0.1:8000/api/prescriptions/1/items
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "items": [
        {
            "drug_id": 4,
            "quantity": 10
        }
    ]
}
```
**Expected:** 422, error: expected_date required

---

### 4.4 Mark Item as Available
```
PATCH http://127.0.0.1:8000/api/prescription-items/5
Authorization: Bearer {pharmacist_token}
```
**Expected:** 200, item marked available, stock decreased

---

### 4.5 Mark Item as Available - Already Available - Should Fail
```
PATCH http://127.0.0.1:8000/api/prescription-items/1
Authorization: Bearer {pharmacist_token}
```
**Expected:** 422, error: already available

---

### 4.6 Mark Item as Available - Insufficient Stock - Should Fail
```
PATCH http://127.0.0.1:8000/api/prescription-items/5
Authorization: Bearer {pharmacist_token}
```
**Expected:** 422, error: insufficient stock (if stock < quantity)

---

## 5. Appointments

### 5.1 Book Appointment (Patient)
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "datetime": "2025-12-15 14:30:00"
}
```
**Expected:** 201, appointment created, notifications created

---

### 5.2 Book Appointment - Past Date - Should Fail
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "datetime": "2024-01-01 10:00:00"
}
```
**Expected:** 422, error: datetime must be in future

---

### 5.3 Book Appointment - Invalid Doctor - Should Fail
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 999,
    "datetime": "2025-12-15 14:30:00"
}
```
**Expected:** 422, error: doctor not found

---

### 5.4 Book Appointment - Non-Doctor User - Should Fail
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 3,
    "datetime": "2025-12-15 14:30:00"
}
```
**Expected:** 422, error: invalid doctor (user is patient, not doctor)

---

### 5.5 Get My Appointments (Patient)
```
GET http://127.0.0.1:8000/api/appointments/my
Authorization: Bearer {patient_token}
```
**Expected:** 200, patient's appointments

---

### 5.6 Get Doctor Appointments
```
GET http://127.0.0.1:8000/api/appointments/doctor
Authorization: Bearer {doctor_token}
```
**Expected:** 200, doctor's appointments

---

## 6. Notifications

### 6.1 Get Notifications
```
GET http://127.0.0.1:8000/api/notifications
Authorization: Bearer {patient_token}
```
**Expected:** 200, user's notifications

---

### 6.2 Mark Notification as Read
```
PATCH http://127.0.0.1:8000/api/notifications/1/read
Authorization: Bearer {patient_token}
```
**Expected:** 200, notification marked as read

---

### 6.3 Mark Other User's Notification - Should Fail
```
PATCH http://127.0.0.1:8000/api/notifications/1/read
Authorization: Bearer {different_user_token}
```
**Expected:** 403, error: unauthorized

---

## 7. Admin

### 7.1 Get All Users (Admin)
```
GET http://127.0.0.1:8000/api/admin/users
Authorization: Bearer {admin_token}
```
**Expected:** 200, all users

---

### 7.2 Get User Details (Admin)
```
GET http://127.0.0.1:8000/api/admin/users/1
Authorization: Bearer {admin_token}
```
**Expected:** 200, user details with counts

---

### 7.3 Make User Admin
```
POST http://127.0.0.1:8000/api/admin/users/2/make-admin
Authorization: Bearer {admin_token}
```
**Expected:** 200, user role changed to admin

---

### 7.4 Make User Admin - Already Admin - Should Fail
```
POST http://127.0.0.1:8000/api/admin/users/1/make-admin
Authorization: Bearer {admin_token}
```
**Expected:** 422, error: already admin

---

### 7.5 Remove Admin Role
```
POST http://127.0.0.1:8000/api/admin/users/2/remove-admin
Authorization: Bearer {admin_token}
```
**Expected:** 200, admin role removed

---

### 7.6 Remove Admin - Not Admin - Should Fail
```
POST http://127.0.0.1:8000/api/admin/users/3/remove-admin
Authorization: Bearer {admin_token}
```
**Expected:** 422, error: user is not admin

---

## 8. Drug Reservations

### 8.1 Reserve Drug - Available in Stock - Should Fail
```
POST http://127.0.0.1:8000/api/drug-reservations
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "drug_id": 1,
    "quantity": 5
}
```
**Expected:** 422, error: drug is available in stock

---

### 8.2 Reserve Drug - Out of Stock
```
POST http://127.0.0.1:8000/api/drug-reservations
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "drug_id": 4,
    "quantity": 10,
    "notes": "Urgent need"
}
```
**Expected:** 201, reservation created, position in queue

---

### 8.3 Reserve Drug - Multiple Patients (FIFO Test)
```
POST http://127.0.0.1:8000/api/drug-reservations
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "drug_id": 4,
    "quantity": 5
}
```
**Then with different patient:**
```
POST http://127.0.0.1:8000/api/drug-reservations
Authorization: Bearer {patient2_token}
Content-Type: application/json

{
    "drug_id": 4,
    "quantity": 3
}
```
**Expected:** 201, second reservation has priority 2

---

### 8.4 Get My Reservations (Patient)
```
GET http://127.0.0.1:8000/api/drug-reservations/my
Authorization: Bearer {patient_token}
```
**Expected:** 200, patient's reservations

---

### 8.5 Get Pending Reservations (Pharmacist)
```
GET http://127.0.0.1:8000/api/drug-reservations/pending
Authorization: Bearer {pharmacist_token}
```
**Expected:** 200, all pending reservations

---

### 8.6 Get Pending Reservations - Filter by Drug
```
GET http://127.0.0.1:8000/api/drug-reservations/pending?drug_id=4
Authorization: Bearer {pharmacist_token}
```
**Expected:** 200, pending reservations for specific drug

---

### 8.7 Cancel Reservation (Patient)
```
DELETE http://127.0.0.1:8000/api/drug-reservations/1
Authorization: Bearer {patient_token}
```
**Expected:** 200, reservation cancelled

---

### 8.8 Cancel Reservation - Not Owner - Should Fail
```
DELETE http://127.0.0.1:8000/api/drug-reservations/1
Authorization: Bearer {different_patient_token}
```
**Expected:** 403, error: unauthorized

---

### 8.9 Add Stock - Auto Fulfill Reservations (FIFO)
```
PUT http://127.0.0.1:8000/api/drugs/4
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "add_stock": 10
}
```
**Expected:** 200, stock added, reservations fulfilled in FIFO order, notifications sent

---

### 8.10 Add Stock - Partial Fulfillment
```
PUT http://127.0.0.1:8000/api/drugs/4
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "add_stock": 5
}
```
**Expected:** 200, first reservation partially fulfilled, second still pending

---

## 9. Doctor Schedules

### 9.1 Create Schedule (Doctor)
```
POST http://127.0.0.1:8000/api/doctor-schedules
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "date": "2025-11-27",
    "max_appointments": 10,
    "start_time": "09:00",
    "end_time": "17:00",
    "appointment_duration": 30
}
```
**Expected:** 201, schedule created

---

### 9.2 Create Schedule (Admin for Any Doctor)
```
POST http://127.0.0.1:8000/api/doctor-schedules
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "doctor_id": 5,
    "date": "2025-11-27",
    "max_appointments": 15
}
```
**Expected:** 201, schedule created

---

### 9.3 Create Schedule - Doctor for Another Doctor - Should Fail
```
POST http://127.0.0.1:8000/api/doctor-schedules
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
    "doctor_id": 5,
    "date": "2025-11-27",
    "max_appointments": 10
}
```
**Expected:** 403, error: doctors can only create schedules for themselves

---

### 9.4 Get All Schedules
```
GET http://127.0.0.1:8000/api/doctor-schedules
Authorization: Bearer {any_token}
```
**Expected:** 200, all schedules

---

### 9.5 Get Schedules - Filter by Doctor
```
GET http://127.0.0.1:8000/api/doctor-schedules?doctor_id=2
Authorization: Bearer {any_token}
```
**Expected:** 200, schedules for specific doctor

---

### 9.6 Get Available Slots
```
GET http://127.0.0.1:8000/api/doctor-schedules/available-slots?doctor_id=2&date=2025-11-27
Authorization: Bearer {any_token}
```
**Expected:** 200, available slots count

---

### 9.7 Delete Schedule (Doctor - Own Schedule)
```
DELETE http://127.0.0.1:8000/api/doctor-schedules/1
Authorization: Bearer {doctor_token}
```
**Expected:** 200, schedule deleted

---

### 9.8 Delete Schedule (Admin - Any Schedule)
```
DELETE http://127.0.0.1:8000/api/doctor-schedules/1
Authorization: Bearer {admin_token}
```
**Expected:** 200, schedule deleted

---

### 9.9 Delete Schedule - Doctor for Another Doctor - Should Fail
```
DELETE http://127.0.0.1:8000/api/doctor-schedules/2
Authorization: Bearer {doctor_token}
```
**Expected:** 403, error: unauthorized

---

### 9.10 Book Appointment - Auto Schedule (No datetime)
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2
}
```
**Expected:** 201, appointment auto-scheduled to next available slot

---

### 9.11 Book Appointment - Preferred Date
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "preferred_date": "2025-11-28"
}
```
**Expected:** 201, appointment scheduled on or after preferred date

---

### 9.12 Book Appointment - Day Full (Auto Next Day)
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "datetime": "2025-11-27 10:00:00"
}
```
**Expected:** 201, if day is full, auto-scheduled to next available day

---

### 9.13 Book Appointment - Multiple Appointments (Fill Day)
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "datetime": "2025-11-27 09:00:00"
}
```
**Repeat 10 times to fill the day, then:**
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "preferred_date": "2025-11-27"
}
```
**Expected:** 201, 11th appointment auto-scheduled to 2025-11-28

---

### 9.14 Send Notification (Pharmacist)
```
POST http://127.0.0.1:8000/api/notifications/send
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "user_id": 3,
    "title": "Your prescription is ready",
    "body": "Please visit the pharmacy to collect your medication."
}
```
**Expected:** 201, notification sent

---

### 9.15 Send Notification (Admin)
```
POST http://127.0.0.1:8000/api/notifications/send
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "user_id": 2,
    "title": "Schedule Update",
    "body": "Your schedule has been updated."
}
```
**Expected:** 201, notification sent

---

### 9.16 Send Notification - Non-Pharmacist/Admin - Should Fail
```
POST http://127.0.0.1:8000/api/notifications/send
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "user_id": 3,
    "title": "Test",
    "body": "Test"
}
```
**Expected:** 403, error: only pharmacists or admins can send notifications

---

### 9.17 Send Notification - Invalid User Role - Should Fail
```
POST http://127.0.0.1:8000/api/notifications/send
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "user_id": 4,
    "title": "Test",
    "body": "Test"
}
```
**Expected:** 422, error: notifications can only be sent to patients, doctors, or admins

---

## 🔒 Security Tests

### S1. Access Without Token - Should Fail
```
GET http://127.0.0.1:8000/api/prescriptions
```
**Expected:** 401, error: unauthenticated

---

### S2. Doctor Access Patient Route - Should Fail
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
    "doctor_id": 2,
    "datetime": "2025-12-15 14:30:00"
}
```
**Expected:** 403, error: only patients can book appointments

---

### S3. Patient Access Doctor Route - Should Fail
```
POST http://127.0.0.1:8000/api/prescriptions
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "patient_id": 3,
    "notes": "Test"
}
```
**Expected:** 403, error: only doctors can create prescriptions

---

### S4. Pharmacist Access Doctor Route - Should Fail
```
POST http://127.0.0.1:8000/api/prescriptions
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "patient_id": 3,
    "notes": "Test"
}
```
**Expected:** 403, error: only doctors can create prescriptions

---

### S5. Non-Admin Access Admin Route - Should Fail
```
GET http://127.0.0.1:8000/api/admin/users
Authorization: Bearer {patient_token}
```
**Expected:** 403, error: forbidden

---

## ✅ Validation Tests

### V1. Create Prescription - Missing patient_id
```
POST http://127.0.0.1:8000/api/prescriptions
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
    "notes": "Test"
}
```
**Expected:** 422, error: patient_id required

---

### V2. Create Prescription - Invalid patient_id
```
POST http://127.0.0.1:8000/api/prescriptions
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
    "patient_id": 999,
    "notes": "Test"
}
```
**Expected:** 422, error: patient not found

---

### V3. Add Items - Missing items array
```
POST http://127.0.0.1:8000/api/prescriptions/1/items
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{}
```
**Expected:** 422, error: items required

---

### V4. Add Items - Empty items array
```
POST http://127.0.0.1:8000/api/prescriptions/1/items
Authorization: Bearer {pharmacist_token}
Content-Type: application/json

{
    "items": []
}
```
**Expected:** 422, error: items array must have at least 1 item

---

### V5. Book Appointment - Missing datetime
```
POST http://127.0.0.1:8000/api/appointments
Authorization: Bearer {patient_token}
Content-Type: application/json

{
    "doctor_id": 2
}
```
**Expected:** 422, error: datetime required

---

## 📊 Checklist للاختبار الكامل

### Authentication
- [ ] Login - Admin
- [ ] Login - Doctor
- [ ] Login - Patient
- [ ] Login - Pharmacist
- [ ] Register - Patient
- [ ] Register - Doctor
- [ ] Me
- [ ] Logout

### Drugs
- [ ] Get All Drugs
- [ ] Get Drug by ID
- [ ] Create Drug (Pharmacist)
- [ ] Create Drug (Admin)
- [ ] Update Drug
- [ ] Delete Drug (Admin)

### Prescriptions
- [ ] Create Prescription
- [ ] Create Prescription with Image
- [ ] Get All Prescriptions (Doctor)
- [ ] Get All Prescriptions (Patient)
- [ ] Get Prescription by ID
- [ ] Update Prescription
- [ ] Delete Prescription

### Prescription Items
- [ ] Add Items - Available
- [ ] Add Items - Unavailable (with expected_date)
- [ ] Add Items - Unavailable (without expected_date) - Should Fail
- [ ] Mark Item as Available
- [ ] Mark Item - Already Available - Should Fail

### Appointments
- [ ] Book Appointment
- [ ] Book Appointment - Past Date - Should Fail
- [ ] Book Appointment - Auto Schedule (No datetime)
- [ ] Book Appointment - Preferred Date
- [ ] Book Appointment - Day Full (Auto Next Day)
- [ ] Get My Appointments
- [ ] Get Doctor Appointments

### Notifications
- [ ] Get Notifications
- [ ] Mark as Read
- [ ] Mark Other User's - Should Fail
- [ ] Send Notification (Pharmacist)
- [ ] Send Notification (Admin)
- [ ] Send Notification - Wrong Role - Should Fail

### Admin
- [ ] Get All Users
- [ ] Get User Details
- [ ] Make User Admin
- [ ] Remove Admin

### Security
- [ ] Access Without Token - Should Fail
- [ ] Wrong Role Access - Should Fail

### Validation
- [ ] Missing Required Fields - Should Fail
- [ ] Invalid Data - Should Fail

### Drug Reservations
- [ ] Reserve Drug - Out of Stock
- [ ] Reserve Drug - Available - Should Fail
- [ ] Get My Reservations
- [ ] Get Pending Reservations (Pharmacist)
- [ ] Cancel Reservation
- [ ] Add Stock - Auto Fulfill (FIFO)
- [ ] Add Stock - Partial Fulfillment

### Doctor Schedules
- [ ] Create Schedule (Doctor)
- [ ] Create Schedule (Admin)
- [ ] Get All Schedules
- [ ] Get Available Slots
- [ ] Delete Schedule
- [ ] Book Appointment - Auto Schedule
- [ ] Book Appointment - Day Full (Auto Next Day)

---

**تم إنشاء هذا الملف بواسطة AI Assistant**  
**آخر تحديث: 2025-11-26**

