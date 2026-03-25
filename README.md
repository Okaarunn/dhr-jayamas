# Jayamas K3 System

Aplikasi manajemen keselamatan kerja (K3) berbasis web yang dibangun menggunakan CodeIgniter 4 dengan sistem autentikasi Myth/Auth. Sistem ini dirancang untuk membantu pengelolaan pengguna, data K3, serta kontrol akses berbasis role.

---

## Fitur Utama

- Autentikasi (Login / Logout)
- Manajemen User (Admin)
- Role-based Access Control (Administrator, assembler, QC)
- Session-based authentication
- Flash message & error handling

---

## Tech Stack

- Backend: CodeIgniter 4.7
- Authentication: Myth/Auth
- PHP: ^8.2
- Database: MySQL / MariaDB
- Frontend: Bootstrap, jQuery

---

## Instalasi

### 1. Clone Project

```bash
git clone https://github.com/Okaarunn/k3-jayamas.git
cd k3-jayamas
```

### 2. Install Depedency

composer install

### 3. Setup Environment

cp env .env

### 5. Import Database in phpmyadmin (dhr file)

import dhr to database phpmyadmin

### 6. Run Project

php spark serve

### Default Account

username: aditya
password: admin123
