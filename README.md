# Master Project

**Laravel Starter Project with Larkon Admin Dashboard**

Master Project merupakan fondasi aplikasi administrasi berbasis Laravel yang dirancang agar dapat digunakan kembali untuk membangun berbagai aplikasi bisnis.

## Features

- Larkon Admin Dashboard
- Authentication (Login & Logout)
- Dynamic Menu Management
- User Management
- Role Management
- Permission Management
- Login Logs
- Activity Logs
- Master Data
- Database Seeders
- Super Admin Generator

## Technology Stack

- PHP 8.3+
- Laravel 13
- MySQL
- Bootstrap
- Larkon Admin Dashboard
- Spatie Laravel Permission

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/faisalramdan/master-project.git
cd master-project
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure Environment

```bash
copy .env.example .env
php artisan key:generate
```

### 4. Configure Database

Buat database MySQL baru, kemudian sesuaikan konfigurasi `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=master_project
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migration and Seeder

```bash
php artisan migrate --seed
```

### 6. Create Super Admin

```bash
php artisan app:create-super-admin
```

Masukkan nama, email, dan password administrator melalui terminal.

### 7. Run Application

Terminal pertama:

```bash
php artisan serve
```

Terminal kedua:

```bash
npm run dev
```

Buka aplikasi:

http://127.0.0.1:8000

## Default Menu Structure

### Master Data

- Master Barang
- Master Kriteria
- Master Satuan

### System Management

- Users
- Roles
- Permissions
- Login Logs
- Activity Logs

## Repository

https://github.com/faisalramdan/master-project

## Version

Current Version: v1.1.0
