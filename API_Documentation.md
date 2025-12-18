# Medical Booking System - RESTful API Documentation

This document provides a comprehensive overview of the RESTful API for the Medical Booking System. This API is designed for consumption by an external Flutter mobile application.

## Base URL

`[YOUR_APP_URL]/api`

## Authentication

All protected endpoints require authentication using Laravel Sanctum. After successful login, a `Bearer` token will be returned, which must be included in the `Authorization` header for subsequent requests.

**Endpoint:** `/api/login`
- **Method:** `POST`
- **Description:** Authenticate a user and issue an API token.
- **Request Body (JSON):**
  ```json
  {
    "email": "user@example.com",
    "password": "password"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم تسجيل الدخول بنجاح",
    "data": {
      "user": {
        "id": 1,
        "name": "Test User",
        "email": "user@example.com",
        "phone": "1234567890",
        "role": "patient"
      },
      "token": "YOUR_SANCTUM_TOKEN"
    }
  }
  ```
- **Error Response (JSON):**
  ```json
  {
    "message": "The given data was invalid.",
    "errors": {
      "email": [
        "بيانات الدخول غير صحيحة"
      ]
    }
  }
  ```

**Endpoint:** `/api/register`
- **Method:** `POST`
- **Description:** Register a new patient user.
- **Request Body (JSON):**
  ```json
  {
    "name": "New Patient",
    "email": "new.patient@example.com",
    "phone": "0987654321",
    "password": "password",
    "password_confirmation": "password"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم إنشاء الحساب بنجاح. يرجى تأكيد البريد الإلكتروني",
    "data": {
      "user": {
        "id": 2,
        "name": "New Patient",
        "email": "new.patient@example.com",
        "phone": "0987654321",
        "role": "patient"
      }
    }
  }
  ```

**Endpoint:** `/api/logout`
- **Method:** `POST`
- **Description:** Log out the authenticated user and revoke their API token.
- **Headers:** `Authorization: Bearer YOUR_SANCTUM_TOKEN`
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم تسجيل الخروج بنجاح"
  }
  ```

**Endpoint:** `/api/user`
- **Method:** `GET`
- **Description:** Get the authenticated user's details.
- **Headers:** `Authorization: Bearer YOUR_SANCTUM_TOKEN`
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "data": {
      "user": {
        "id": 1,
        "name": "Test User",
        "email": "user@example.com",
        "phone": "1234567890",
        "role": "patient",
        "email_verified_at": "2023-10-27T10:00:00.000000Z"
      }
    }
  }
  ```

## Role-Based API Endpoints

API routes are grouped by user role under `/api/admin`, `/api/doctor`, `/api/secretary`, and `/api/patient`. Access to these routes is restricted by the `role` middleware.

### Public Endpoints

**Endpoint:** `/api/doctors`
- **Method:** `GET`
- **Description:** Get a list of all doctors. Supports filtering by `department_id` and `search` (name or description).
- **Query Parameters:**
  - `department_id` (optional): Filter doctors by department ID.
  - `search` (optional): Search doctors by name or description.
- **Success Response (JSON):** (Paginated)
  ```json
  {
    "data": [
      {
        "id": 1,
        "user": { ... },
        "department": { ... },
        "clinic": { ... },
        "years_experience": 5,
        "description": "Experienced general practitioner.",
        "amount": "150.00",
        "num_patients": 120,
        "image": "http://your-app-url/storage/uploads/doctors/doctor1.jpg",
        "average_rating": 4.5,
        "total_ratings": 10,
        "created_at": "2023-10-27T10:00:00.000000Z",
        "updated_at": "2023-10-27T10:00:00.000000Z"
      }
    ],
    "links": { ... },
    "meta": { ... }
  }
  ```

**Endpoint:** `/api/doctors/{doctor}`
- **Method:** `GET`
- **Description:** Get details of a specific doctor.
- **Success Response (JSON):**
  ```json
  {
    "data": {
      "id": 1,
      "user": { ... },
      "department": { ... },
      "clinic": { ... },
      "years_experience": 5,
      "description": "Experienced general practitioner.",
      "amount": "150.00",
      "num_patients": 120,
      "image": "http://your-app-url/storage/uploads/doctors/doctor1.jpg",
      "average_rating": 4.5,
      "total_ratings": 10,
      "created_at": "2023-10-27T10:00:00.000000Z",
      "updated_at": "2023-10-27T10:00:00.000000Z"
    }
  }
  ```

**Endpoint:** `/api/departments`
- **Method:** `GET`
- **Description:** Get a list of all departments.
- **Success Response (JSON):**
  ```json
  {
    "data": [
      {
        "id": 1,
        "name": "Cardiology",
        "image": "http://your-app-url/storage/uploads/departments/cardiology.jpg",
        "doctors_count": 5,
        "clinics_count": 3,
        "created_at": "2023-10-27T10:00:00.000000Z",
        "updated_at": "2023-10-27T10:00:00.000000Z"
      }
    ]
  }
  ```

**Endpoint:** `/api/clinics`
- **Method:** `GET`
- **Description:** Get a list of all clinics.
- **Success Response (JSON):**
  ```json
  {
    "data": [
      {
        "id": 1,
        "doctor": { ... },
        "department": { ... },
        "name": "City Clinic",
        "address": "123 Main St",
        "phone": "1122334455",
        "bank_account": "123456789",
        "logo": "http://your-app-url/storage/uploads/clinics/city_clinic.png",
        "created_at": "2023-10-27T10:00:00.000000Z",
        "updated_at": "2023-10-27T10:00:00.000000Z"
      }
    ]
  }
  ```

### Admin Endpoints (`/api/admin`)

**Headers:** `Authorization: Bearer YOUR_SANCTUM_TOKEN`

**Endpoint:** `/api/admin/dashboard`
- **Method:** `GET`
- **Description:** Get admin dashboard statistics.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "data": {
      "total_users": 100,
      "total_doctors": 20,
      "total_patients": 70,
      "total_secretaries": 5,
      "total_admins": 5
    }
  }
  ```

**Endpoint:** `/api/admin/users`
- **Method:** `GET`
- **Description:** Get a list of all users. Supports filtering by `role` and `search` (name or email).
- **Query Parameters:**
  - `role` (optional): Filter users by role (admin, doctor, secretary, patient).
  - `search` (optional): Search users by name or email.
- **Success Response (JSON):** (Paginated)
  ```json
  {
    "data": [
      {
        "id": 1,
        "name": "Admin User",
        "email": "admin@example.com",
        "phone": null,
        "role": "admin",
        "email_verified_at": "2023-10-27T10:00:00.000000Z",
        "created_at": "2023-10-27T10:00:00.000000Z",
        "updated_at": "2023-10-27T10:00:00.000000Z"
      }
    ],
    "links": { ... },
    "meta": { ... }
  }
  ```

**Endpoint:** `/api/admin/users`
- **Method:** `POST`
- **Description:** Create a new user.
- **Request Body (JSON):**
  ```json
  {
    "name": "New User",
    "email": "new.user@example.com",
    "phone": "1234567890",
    "password": "password",
    "password_confirmation": "password",
    "role": "patient"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "User created successfully",
    "data": { ...user_resource... }
  }
  ```

**Endpoint:** `/api/admin/users/{user}`
- **Method:** `GET`
- **Description:** Get details of a specific user.
- **Success Response (JSON):**
  ```json
  {
    "data": { ...user_resource... }
  }
  ```

**Endpoint:** `/api/admin/users/{user}`
- **Method:** `PUT`
- **Description:** Update a specific user.
- **Request Body (JSON):** (Partial update allowed)
  ```json
  {
    "name": "Updated User Name",
    "role": "doctor"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "User updated successfully",
    "data": { ...user_resource... }
  }
  ```

**Endpoint:** `/api/admin/users/{user}`
- **Method:** `DELETE`
- **Description:** Delete a specific user.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "User deleted successfully"
  }
  ```

**Endpoint:** `/api/admin/join-requests`
- **Method:** `GET`
- **Description:** Get a list of doctor join requests. Supports filtering by `status` (pending, approved, rejected).
- **Query Parameters:**
  - `status` (optional): Filter join requests by status.
- **Success Response (JSON):** (Paginated)
  ```json
  {
    "status": "success",
    "data": [
      {
        "id": 1,
        "user": { ...user_resource... },
        "department": { ...department_resource... },
        "clinic_name": "Doctor John's Clinic",
        "clinic_phone": "1234567890",
        "clinic_address": "123 Clinic Road",
        "bank_account": "987654321",
        "status": "pending",
        "reviewed_at": null,
        "created_at": "2023-10-27T10:00:00.000000Z",
        "updated_at": "2023-10-27T10:00:00.000000Z"
      }
    ]
  }
  ```

**Endpoint:** `/api/admin/join-requests/{id}/approve`
- **Method:** `POST`
- **Description:** Approve a doctor join request. This will create a doctor and clinic profile for the user.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم قبول طلب الانضمام بنجاح"
  }
  ```

**Endpoint:** `/api/admin/join-requests/{id}/reject`
- **Method:** `POST`
- **Description:** Reject a doctor join request.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم رفض طلب الانضمام"
  }
  ```

### Doctor Endpoints (`/api/doctor`)

**Headers:** `Authorization: Bearer YOUR_SANCTUM_TOKEN`

**Endpoint:** `/api/doctor/dashboard`
- **Method:** `GET`
- **Description:** Get doctor dashboard statistics.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "data": {
      "doctor": { ...doctor_resource... },
      "stats": {
        "total_bookings": 50,
        "pending_bookings": 5,
        "confirmed_bookings": 30,
        "treated_bookings": 15,
        "canceled_bookings": 0
      }
    }
  }
  ```

**Endpoint:** `/api/doctor/profile`
- **Method:** `PUT`
- **Description:** Update the authenticated doctor's profile.
- **Request Body (JSON):** (Partial update allowed)
  ```json
  {
    "years_experience": 7,
    "description": "Updated description for the doctor.",
    "amount": 200.00
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "Profile updated successfully",
    "data": { ...doctor_resource... }
  }
  ```

**Endpoint:** `/api/doctor/profile/image`
- **Method:** `POST`
- **Description:** Upload a profile image for the authenticated doctor.
- **Request Body (multipart/form-data):**
  - `image`: (File) The image file (JPG, PNG, GIF, SVG, max 2MB).
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "Image uploaded successfully",
    "data": { ...doctor_resource... }
  }
  ```

**Endpoint:** `/api/doctor/bookings`
- **Method:** `GET`
- **Description:** Get a list of bookings for the authenticated doctor. Supports filtering by `status` (pending, confirmed, treated, canceled).
- **Query Parameters:**
  - `status` (optional): Filter bookings by status.
- **Success Response (JSON):** (Paginated)
  ```json
  {
    "data": [
      {
        "id": 1,
        "doctor": { ... },
        "patient": { ... },
        "clinic": { ... },
        "booking_date": "2023-10-27",
        "examination_date": "2023-10-28T10:00:00.000000Z",
        "payment_type": "local",
        "is_confirmed": true,
        "is_treated": false,
        "canceled_by_doctor": null,
        "status": "confirmed",
        "status_arabic": "مؤكد",
        "created_at": "2023-10-27T10:00:00.000000Z",
        "updated_at": "2023-10-27T10:00:00.000000Z"
      }
    ],
    "links": { ... },
    "meta": { ... }
  }
  ```

**Endpoint:** `/api/doctor/bookings/{booking}/confirm`
- **Method:** `POST`
- **Description:** Confirm payment for a specific booking.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم تأكيد الدفع بنجاح"
  }
  ```

**Endpoint:** `/api/doctor/bookings/{booking}/treat`
- **Method:** `POST`
- **Description:** Mark a specific booking as treated.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم وضع علامة اكتمال العلاج بنجاح"
  }
  ```

**Endpoint:** `/api/doctor/bookings/{booking}/cancel`
- **Method:** `POST`
- **Description:** Cancel a specific booking.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم إلغاء الحجز بنجاح"
  }
  ```

**Endpoint:** `/api/doctor/work-times`
- **Method:** `GET`
- **Description:** Get the authenticated doctor's work times.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "data": [
      {
        "id": 1,
        "entity_type": "App\\Models\\Doctor",
        "entity_id": 1,
        "day": "Sunday",
        "start_time": "09:00:00",
        "end_time": "17:00:00",
        "created_at": "2023-10-27T10:00:00.000000Z",
        "updated_at": "2023-10-27T10:00:00.000000Z"
      }
    ]
  }
  ```

**Endpoint:** `/api/doctor/work-times`
- **Method:** `POST`
- **Description:** Add a new work time for the authenticated doctor.
- **Request Body (JSON):**
  ```json
  {
    "day": "Sunday",
    "start_time": "09:00",
    "end_time": "17:00"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "Work time added successfully",
    "data": { ...work_time_object... }
  }
  ```

**Endpoint:** `/api/doctor/work-times`
- **Method:** `PUT`
- **Description:** Update an existing work time for the authenticated doctor.
- **Request Body (JSON):**
  ```json
  {
    "id": 1,
    "day": "Sunday",
    "start_time": "10:00",
    "end_time": "18:00"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "Work time updated successfully",
    "data": { ...work_time_object... }
  }
  ```

**Endpoint:** `/api/doctor/work-times`
- **Method:** `DELETE`
- **Description:** Delete a work time for the authenticated doctor.
- **Request Body (JSON):**
  ```json
  {
    "id": 1
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "Work time deleted successfully"
  }
  ```

**Endpoint:** `/api/doctor/absences`
- **Method:** `GET`
- **Description:** Get the authenticated doctor's absences.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "data": [
      {
        "id": 1,
        "doctor_id": 1,
        "from_date": "2023-11-01",
        "to_date": "2023-11-05",
        "from_time": null,
        "to_time": null,
        "reason": "Vacation",
        "created_at": "2023-10-27T10:00:00.000000Z",
        "updated_at": "2023-10-27T10:00:00.000000Z"
      }
    ]
  }
  ```

**Endpoint:** `/api/doctor/absences`
- **Method:** `POST`
- **Description:** Add a new absence for the authenticated doctor.
- **Request Body (JSON):**
  ```json
  {
    "from_date": "2023-11-01",
    "to_date": "2023-11-05",
    "from_time": "09:00",
    "to_time": "17:00",
    "reason": "Vacation"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "Absence added successfully",
    "data": { ...absence_object... }
  }
  ```

**Endpoint:** `/api/doctor/absences`
- **Method:** `PUT`
- **Description:** Update an existing absence for the authenticated doctor.
- **Request Body (JSON):**
  ```json
  {
    "id": 1,
    "from_date": "2023-11-01",
    "to_date": "2023-11-06",
    "reason": "Extended Vacation"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "Absence updated successfully",
    "data": { ...absence_object... }
  }
  ```

**Endpoint:** `/api/doctor/absences`
- **Method:** `DELETE`
- **Description:** Delete an absence for the authenticated doctor.
- **Request Body (JSON):**
  ```json
  {
    "id": 1
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "Absence deleted successfully"
  }
  ```

### Secretary Endpoints (`/api/secretary`)

**Headers:** `Authorization: Bearer YOUR_SANCTUM_TOKEN`

**Endpoint:** `/api/secretary/dashboard`
- **Method:** `GET`
- **Description:** Get secretary dashboard statistics for their assigned doctor.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "data": {
      "secretary": { ...secretary_object... },
      "doctor": { ...doctor_resource... },
      "stats": {
        "total_bookings": 50,
        "pending_bookings": 5,
        "confirmed_bookings": 30,
        "treated_bookings": 15,
        "canceled_bookings": 0
      }
    }
  }
  ```

**Endpoint:** `/api/secretary/bookings`
- **Method:** `GET`
- **Description:** Get a list of bookings for the secretary's assigned doctor. Supports filtering by `status`.
- **Query Parameters:**
  - `status` (optional): Filter bookings by status.
- **Success Response (JSON):** (Paginated)
  ```json
  {
    "data": [
      { ...booking_resource... }
    ],
    "links": { ... },
    "meta": { ... }
  }
  ```

**Endpoint:** `/api/secretary/bookings/{booking}/confirm`
- **Method:** `POST`
- **Description:** Confirm payment for a specific booking (for assigned doctor).
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم تأكيد الدفع بنجاح"
  }
  ```

**Endpoint:** `/api/secretary/bookings/{booking}/treat`
- **Method:** `POST`
- **Description:** Mark a specific booking as treated (for assigned doctor).
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم وضع علامة اكتمال العلاج بنجاح"
  }
  ```

**Endpoint:** `/api/secretary/bookings/{booking}/cancel`
- **Method:** `POST`
- **Description:** Cancel a specific booking (for assigned doctor).
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم إلغاء الحجز بنجاح"
  }
  ```

### Patient Endpoints (`/api/patient`)

**Headers:** `Authorization: Bearer YOUR_SANCTUM_TOKEN`

**Endpoint:** `/api/patient/dashboard`
- **Method:** `GET`
- **Description:** Get patient dashboard statistics.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "data": {
      "user": { ...user_object... },
      "stats": {
        "total_bookings": 10,
        "pending_bookings": 2,
        "confirmed_bookings": 6,
        "treated_bookings": 2,
        "canceled_bookings": 0,
        "unread_notifications": 3
      }
    }
  }
  ```

**Endpoint:** `/api/patient/join-request`
- **Method:** `POST`
- **Description:** Submit a doctor join request (if the patient wants to become a doctor).
- **Request Body (JSON):**
  ```json
  {
    "department_id": 1,
    "clinic_name": "My Future Clinic",
    "clinic_phone": "1234567890",
    "clinic_address": "456 Future Road",
    "bank_account": "1122334455"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم إرسال طلب الانضمام بنجاح. سيتم مراجعته من قبل الإدارة",
    "data": { ...join_request_object... }
  }
  ```

**Endpoint:** `/api/patient/join-request/status`
- **Method:** `GET`
- **Description:** Get the status of the authenticated patient's latest join request.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "data": { ...join_request_resource... }
  }
  ```

**Endpoint:** `/api/patient/bookings`
- **Method:** `GET`
- **Description:** Get a list of bookings for the authenticated patient. Supports filtering by `status`.
- **Query Parameters:**
  - `status` (optional): Filter bookings by status.
- **Success Response (JSON):** (Paginated)
  ```json
  {
    "data": [
      { ...booking_resource... }
    ],
    "links": { ... },
    "meta": { ... }
  }
  ```

**Endpoint:** `/api/patient/bookings`
- **Method:** `POST`
- **Description:** Create a new booking for the authenticated patient.
- **Request Body (JSON):**
  ```json
  {
    "doctor_id": 1,
    "clinic_id": 1,
    "examination_date": "2023-11-15 10:00:00",
    "payment_type": "remote",
    "depositor_name": "Patient Name",
    "bank_account_number": "1234567890"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم إنشاء الحجز بنجاح",
    "data": { ...booking_resource... }
  }
  ```

**Endpoint:** `/api/patient/bookings/{booking}`
- **Method:** `GET`
- **Description:** Get details of a specific booking for the authenticated patient.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "data": { ...booking_resource... }
  }
  ```

**Endpoint:** `/api/patient/bookings/{booking}`
- **Method:** `PUT`
- **Description:** Update a specific booking for the authenticated patient.
- **Request Body (JSON):** (Partial update allowed)
  ```json
  {
    "examination_date": "2023-11-16 11:00:00"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم تحديث الحجز بنجاح",
    "data": { ...booking_resource... }
  }
  ```

**Endpoint:** `/api/patient/bookings/{booking}`
- **Method:** `DELETE`
- **Description:** Cancel a specific booking for the authenticated patient.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم إلغاء الحجز بنجاح"
  }
  ```

**Endpoint:** `/api/patient/bookings/{booking}/rate`
- **Method:** `POST`
- **Description:** Rate a treated booking.
- **Request Body (JSON):**
  ```json
  {
    "value": 5,
    "comment": "Excellent service!"
  }
  ```
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم التقييم بنجاح",
    "data": { ...estimation_object... }
  }
  ```

**Endpoint:** `/api/patient/notifications`
- **Method:** `GET`
- **Description:** Get a list of notifications for the authenticated patient.
- **Success Response (JSON):** (Paginated)
  ```json
  {
    "data": [
      {
        "id": 1,
        "user_id": 1,
        "title": "حجز جديد",
        "message": "حجز جديد من المريض Test Patient",
        "type": "system",
        "status": "unread",
        "sent_at": "2023-10-27T10:00:00.000000Z",
        "read_at": null,
        "created_at": "2023-10-27T10:00:00.000000Z",
        "updated_at": "2023-10-27T10:00:00.000000Z"
      }
    ],
    "links": { ... },
    "meta": { ... }
  }
  ```

**Endpoint:** `/api/patient/notifications/{notification}/read`
- **Method:** `POST`
- **Description:** Mark a specific notification as read.
- **Success Response (JSON):**
  ```json
  {
    "status": "success",
    "message": "تم وضع علامة مقروءة للإشعار"
  }
  ```

## Error Handling

API errors will return appropriate HTTP status codes and a JSON response with an `error` status and a `message`.

```json
{
  "status": "error",
  "message": "Error description"
}
```

Validation errors will return a `422 Unprocessable Entity` status with a `message` and an `errors` object containing details for each field.

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field_name": [
      "Validation error message for field_name"
    ]
  }
}
```

## File Uploads

File uploads (e.g., doctor profile image, clinic logo) are handled via `multipart/form-data` requests. Files are stored in organized directories (`/uploads/doctors`, `/uploads/clinics`). The API response will include the public URL to access the uploaded file.

## Localization (Arabic)

All user-facing messages and validation errors are provided in Arabic, supporting RTL (Right-to-Left) display.

## Data Structures (Resources)

All data returned by the API is structured using Laravel API Resources, ensuring consistent and predictable JSON responses.

**User Resource Example:**
```json
{
  "id": 1,
  "name": "Test User",
  "email": "user@example.com",
  "phone": "1234567890",
  "role": "patient",
  "email_verified_at": "2023-10-27T10:00:00.000000Z",
  "created_at": "2023-10-27T10:00:00.000000Z",
  "updated_at": "2023-10-27T10:00:00.000000Z"
}
```

**Doctor Resource Example:**
```json
{
  "id": 1,
  "user": { ...user_resource... },
  "department": { ...department_resource... },
  "clinic": { ...clinic_resource... },
  "years_experience": 5,
  "description": "Experienced general practitioner.",
  "amount": "150.00",
  "num_patients": 120,
  "image": "http://your-app-url/storage/uploads/doctors/doctor1.jpg",
  "average_rating": 4.5,
  "total_ratings": 10,
  "created_at": "2023-10-27T10:00:00.000000Z",
  "updated_at": "2023-10-27T10:00:00.000000Z"
}
```

**Booking Resource Example:**
```json
{
  "id": 1,
  "doctor": { ...doctor_resource... },
  "patient": { ...user_resource... },
  "clinic": { ...clinic_resource... },
  "booking_date": "2023-10-27",
  "examination_date": "2023-10-28T10:00:00.000000Z",
  "payment_date": "2023-10-27T10:00:00.000000Z",
  "payment_type": "local",
  "is_confirmed": true,
  "is_treated": false,
  "canceled_by_doctor": null,
  "depositor_name": null,
  "bank_account_number": null,
  "retriever_name": null,
  "retriever_account": null,
  "status": "confirmed",
  "status_arabic": "مؤكد",
  "created_at": "2023-10-27T10:00:00.000000Z",
  "updated_at": "2023-10-27T10:00:00.000000Z"
}
```

This documentation covers the main API endpoints and their expected behavior. For more detailed information on specific fields or complex interactions, please refer to the Laravel codebase and model definitions.

