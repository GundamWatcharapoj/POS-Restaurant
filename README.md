#  POS Restaurant - Installation & Setup Guide

A comprehensive Point of Sale (POS) system for restaurant management, built with **Laravel**, **MySQL**, and modern frontend tools.

---

## 📋 System Requirements

Before you begin, ensure you have the following installed on your machine:
* **PHP** (>= 8.1)
* **Composer** (>= 2.0)
* **Node.js** (>= 18.x) & **NPM**
* **MySQL** / **MariaDB** (via XAMPP, Laragon, or standalone)

---

## 🚀 Step-by-Step Installation

### 1. Download the Project from GitHub
* Go to the repository: [POS-Restaurant on GitHub](https://github.com/Gundamlnwza191/POS-Restaurant)
* Click the **Code** button and select **Download ZIP**.
* Extract the downloaded ZIP archive into your desired folder on your computer.

---

### 2. Navigate to the Project Directory
Open your Terminal, Command Prompt, or PowerShell, and navigate to the project root:

```bash
cd POS-Restaurant
```

---

### 3. Install PHP Dependencies
Install all required backend packages using **Composer**:

```bash
composer install
```

---

### 4. Configure Environment File
Create your `.env` configuration file by copying `.env.example`:

* **Windows (Command Prompt / PowerShell):**
  ```powershell
  copy .env.example .env
  ```
* **macOS / Linux:**
  ```bash
  cp .env.example .env
  ```

Next, generate the application encryption key:

```bash
php artisan key:generate
```

---

### 5. Set Up the Database
Open the `.env` file in your text editor (VS Code, Notepad++, etc.) and update the database connection settings to match your MySQL environment:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_restaurant
DB_USERNAME=root
DB_PASSWORD=
```

> ⚠️ **Note:** Create an empty database named `pos_restaurant` (or your chosen `DB_DATABASE` name) in phpMyAdmin or your database manager before proceeding.

---

### 6. Run Database Migrations & Seeders
Execute the migrations to build the database schema and insert initial default data:

```bash
php artisan migrate --seed
```

*(Alternatively, run `php artisan migrate` first, followed by `php artisan db:seed`)*

---

### 7. Install & Build Frontend Assets
Install frontend Node.js packages and compile the assets:

```bash
npm install
npm run build
```

---

### 8. Start the Local Server
Start Laravel's built-in development server:

```bash
php artisan serve
```

The server will start running at:
```text
http://127.0.0.1:8000
```

---

### 9. Access the Application
Open your web browser and navigate to:

👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

The **POS Restaurant** application is now fully installed and ready to use! 🎉

---

## 🛠️ Common Troubleshooting

* **Permission Denied (Storage / Cache):**
  Run `php artisan storage:link` and ensure `storage` and `bootstrap/cache` directories are writable.
* **Database Connection Failed:**
  Verify that your MySQL service is running and credentials in `.env` match your local server settings.
* **Missing Key Error:**
  Run `php artisan key:generate` and restart `php artisan serve`.

---

## 👨‍💻 Developer Information

**Watcharapoj Vichachang**  
* **GitHub Profile:** [github.com/GundamWatcharapoj](https://github.com/GundamWatcharapoj)
* **Project Repository:** [POS-Restaurant](https://github.com/GundamWatcharapoj/POS-Restaurant)
