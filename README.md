<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# POS Restaurant

## Installation Guide

### 1. ดาวน์โหลดโปรเจคจาก GitHub

ไปที่หน้า Repository ของโปรเจคตามลิงก์ด้านล่าง

https://github.com/Gundamlnwza191/POS-Restaurant

จากนั้นกดปุ่ม **Code** แล้วเลือก **Download ZIP**

เมื่อดาวน์โหลดเสร็จแล้ว ให้แตกไฟล์ ZIP ลงในเครื่องคอมพิวเตอร์ของคุณ

---

### 2. เข้าไปที่โฟลเดอร์โปรเจค

เปิด Terminal / Command Prompt / PowerShell แล้วใช้คำสั่ง

```bash
cd POS-Restaurant
```

เพื่อเข้าไปยังโฟลเดอร์ของโปรเจค

---

### 3. ติดตั้ง PHP Dependencies

โปรเจคนี้พัฒนาด้วย **Laravel** จึงต้องติดตั้ง Package ที่จำเป็นผ่าน Composer

```bash
composer install
```

ระบบจะติดตั้ง Library ทั้งหมดที่กำหนดไว้ในไฟล์ `composer.json`

---

### 4. ตั้งค่า Environment

คัดลอกไฟล์ `.env.example` เป็น `.env`

บน Windows สามารถใช้คำสั่ง:

```powershell
copy .env.example .env
```

จากนั้นสร้าง Application Key:

```bash
php artisan key:generate
```

---

### 5. ตั้งค่าฐานข้อมูล

เปิดไฟล์ `.env` และตั้งค่าการเชื่อมต่อฐานข้อมูลให้ตรงกับเครื่องของคุณ เช่น

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=
```

จากนั้นสร้าง Database ตามชื่อที่กำหนดไว้ใน `.env`

---

### 6. สร้างตารางในฐานข้อมูล

ใช้คำสั่ง:

```bash
php artisan migrate
```

หากโปรเจคมี Seeder และต้องการเพิ่มข้อมูลตัวอย่าง สามารถใช้:

```bash
php artisan db:seed
```

หรือ:

```bash
php artisan migrate --seed
```

---

### 7. ติดตั้ง Frontend Dependencies

โปรเจคใช้ Vite สำหรับจัดการ Frontend Assets จึงต้องติดตั้ง Node.js Dependencies

```bash
npm install
```

จากนั้น Build Assets:

```bash
npm run build
```

---

### 8. รันระบบ

เริ่ม Laravel Development Server:

```bash
php artisan serve
```

โดยปกติระบบจะทำงานที่:

```text
http://127.0.0.1:8000
```

---

### 9. เปิดใช้งานระบบใน Browser

เปิดเว็บเบราว์เซอร์และเข้าไปที่:

```text
http://127.0.0.1:8000
```

จากนั้นระบบ **POS Restaurant** จะพร้อมใช้งาน.

---

## Developer

**Watcharapoj Vichachang**

GitHub: https://github.com/Gundamlnwza191
