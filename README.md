# MediConnect API - Advanced Medical Booking System 🏥

**MediConnect API** is a robust, professionally architected RESTful API built with **Laravel**, designed to power modern multi-platform medical booking applications. It provides a complete backend solution for connecting Patients, Doctors, Secretaries, and Administrators in a seamless healthcare ecosystem.

## 🚀 Key Features

### 🔐 Advanced Authentication & Security
*   **Secure API Authentication** using Laravel Sanctum (Bearer Tokens).
*   **Role-Based Access Control (RBAC)**: Distinct permissions for `Admin`, `Doctor`, `Secretary`, and `Patient`.
*   **Data Protection**: Secure handling of user data and passwords.

### 🩺 Comprehensive Role Management
*   **Admin Dashboard**: Full control over users, doctor capabilities, and system monitoring.
*   **Doctor Portal**:
    *   Manage personal profile and professional details.
    *   Set working hours and track absences.
    *   View and manage appointments (Confirm, Treat, Cancel).
*   **Secretary Access**:
    *   Dedicated access to manage assigned doctor's appointments.
    *   Streamlined booking flow management.
*   **Patient Experience**:
    *   Browse clinics, departments, and doctors.
    *   Book, view, and manage appointments.
    *   Submit requests to join as a medical professional.

### 📅 Smart Appointment System
*   **Booking Lifecycle**: Full flow from `Pending` -> `Confirmed` -> `Treated` or `Canceled`.
*   **Real-time Status**: Tracking of booking states with multi-language support (Arabic/English ready).
*   **Filtering**: Advanced filtering for bookings by status and date.

### 🏢 Clinic & Department Management
*   Hierarchical structure: Departments -> Clinics -> Doctors.
*   Media management for profile images and clinic logos.

## 🛠️ Technology Stack

*   **Framework**: [Laravel 10.x](https://laravel.com)
*   **Language**: PHP 8.1+
*   **Database**: MySQL
*   **Authentication**: Laravel Sanctum
*   **API Structure**: RESTful Standard

## 📦 Installation

1.  **Clone the repository**
    ```bash
    git clone https://github.com/yourusername/medical-booking-system.git
    cd medical-booking-system
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    ```

3.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Configure your database credentials in the `.env` file.*

4.  **Database Migration (with Seeders)**
    ```bash
    php artisan migrate
    ```

5.  **Serve the Application**
    ```bash
    php artisan serve
    ```
    The API will be available at `http://127.0.0.1:8000/api`.

## 📖 Documentation

Full API documentation is available in the [API_Documentation.md](API_Documentation.md) file included in this repository.

## 🔒 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
