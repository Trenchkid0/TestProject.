# Laravel Technical Test

Project ini dibuat menggunakan **Laravel** sebagai bagian dari technical test.  
Aplikasi terdiri dari **2 tugas utama** yang dapat diakses melalui URL berbeda.

---

## 🛠️ Tech Stack

-   PHP 8+
-   Laravel
-   MySQL / MariaDB
-   Blade Template
-   Tailwind CSS (via CDN)

---

## 📌 Cara Menjalankan Project

1. Clone repository ini
2. Masuk ke folder project
3. Install dependency:
    ```bash
    composer install
    ```
4. cp .env.example .env
5. php artisan key:generate
6. php artisan migrate
7. php artisan serve

Tugas 1 – Halaman Utama
http://127.0.0.1:8000
atau
http://localhost:8000

Tugas 2 – Email Subscription

http://127.0.0.1:8000/subscribe
atau
http://localhost:8000/subscribe
