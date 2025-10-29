Here’s your fully updated, **copy-pastable `README.md`** — with `pnpm dev`, `composer install`, and `php artisan serve` included properly in the installation section 👇

````markdown
# Laravel CRUD
Basic CRUD Operation with Laravel and AdminLTE in a Single Page Application

## 📘 Overview
This project demonstrates a simple **Create, Read, Update, and Delete (CRUD)** operation using **Laravel 5.5** with **AdminLTE** integration.  
It uses Bootstrap modals for create, edit, and delete operations — making it feel like a single-page application.

🎥 [Watch the tutorial here](https://www.youtube.com/watch?v=hiaYGxA8IWQ&list=PLB4AdipoHpxYmPdyI3e-yH58-3CS4qoAf)

---

## 🖼️ Example Preview

1. [Preview 1](https://ibb.co/bGwryb)  
2. [Preview 2](https://ibb.co/f51DBw)

---

## ⚙️ Requirements

Make sure your environment meets the following requirements:

- **PHP** >= 7.0  
- **Composer** installed globally  
- **MySQL** or any supported database  
- **Node.js**, **npm**, or **pnpm** installed  
- **Extensions:**
  - OpenSSL PHP Extension  
  - PDO PHP Extension  
  - Mbstring PHP Extension  
  - Tokenizer PHP Extension  
  - XML PHP Extension

---

## 🚀 Installation Steps

Follow these steps to set up the project locally:

### 1️⃣ Clone the Repository
```bash
git clone https://github.com/fredrick-mwaura/gcpt_serial_number.git
cd laravel-crud
````

### 2️⃣ Install PHP Dependencies

```bash
composer install
```

### 3️⃣ Install JavaScript Dependencies

You can use either **npm** or **pnpm**:

Using npm:

```bash
npm install
```

Or using pnpm:

```bash
pnpm install
```

### 4️⃣ Set Up Environment File

Copy the example `.env` file and configure your database credentials:

```bash
cp .env.example .env
```

Then open `.env` and update the following lines:

```env
APP_NAME="Laravel CRUD"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_crud
DB_USERNAME=root
DB_PASSWORD=
```

### 5️⃣ Generate Application Key

```bash
php artisan key:generate
```

### 6️⃣ Create the Database

Open MySQL and create the database specified in your `.env` file:

```sql
CREATE DATABASE laravel_crud;
```

### 7️⃣ Run Migrations

```bash
php artisan migrate
```

### 8️⃣ (Optional) Seed the Database

If you have seeders:

```bash
php artisan db:seed
```

### 9️⃣ Build Frontend Assets

Using npm:

```bash
npm run dev
```

Or using pnpm:

```bash
pnpm dev
```

### 🔟 Serve the Application

Start the Laravel development server:

```bash
php artisan serve
```

Now open your browser and visit:
👉 [http://localhost:8000](http://localhost:8000)

---

## 🧩 Features

* Laravel 8.5 + AdminLTE integration
* SPA-like CRUD with Bootstrap Modals
* Responsive layout
* Simple and clean UI

---

## 🛠️ Troubleshooting

* If you encounter permission issues:

  ```bash
  sudo chmod -R 775 storage bootstrap/cache
  ```
* Ensure your `.env` file exists and your database is configured properly.
* Run `composer dump-autoload` if classes are not being found.

---

## 📄 License

This project is open-source under the [MIT License](https://opensource.org/licenses/MIT).

