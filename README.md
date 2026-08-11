<p align="center">
<a href="https://laravel.com" target="_blank">
<img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</a>
</p>

# POS Restaurant

ระบบ Point of Sale (POS) สำหรับร้านอาหาร พัฒนาด้วย Laravel

## Installation Guide

### 1. ดาวน์โหลดโปรเจคจาก GitHub

ไปที่หน้า Repository ของโปรเจค:

https://github.com/Gundamlnwza191/POS-Restaurant

กดปุ่ม **Code** → **Download ZIP**

จากนั้นแตกไฟล์ ZIP ลงในเครื่องคอมพิวเตอร์

---

### 2. เข้าไปที่โฟลเดอร์โปรเจค

เปิด Terminal / Command Prompt / PowerShell แล้วใช้คำสั่ง:

```bash
cd POS-Restaurant
```

---

### 3. ติดตั้ง PHP Dependencies

โปรเจคพัฒนาด้วย **Laravel** และใช้ Composer ในการจัดการ Dependencies

```bash
composer install
```

---

### 4. ตั้งค่า Environment

คัดลอก `.env.example` เป็น `.env`

บน Windows:

```powershell
copy .env.example .env
```

จากนั้นสร้าง Application Key:

```bash
php artisan key:generate
```

---

### 5. ตั้งค่าฐานข้อมูล

เปิดไฟล์ `.env` และตั้งค่าฐานข้อมูล เช่น:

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

```bash
php artisan migrate
```

หากต้องการเพิ่มข้อมูลจาก Seeder:

```bash
php artisan db:seed
```

หรือ:

```bash
php artisan migrate --seed
```

---

### 7. ติดตั้ง Frontend Dependencies

ติดตั้ง Node.js Dependencies:

```bash
npm install
```

จากนั้น Build Frontend Assets:

```bash
npm run build
```

---

### 8. รันระบบ

เริ่ม Laravel Development Server:

```bash
php artisan serve
```

ระบบจะทำงานที่:

```text
http://127.0.0.1:8000
```

---

### 9. เปิดใช้งานระบบ

เปิด Browser และเข้า:

http://127.0.0.1:8000

จากนั้นระบบ **POS Restaurant** จะพร้อมใช้งาน

---

## Developer

**Watcharapoj Vichachang**

GitHub: https://github.com/Gundamlnwza191
