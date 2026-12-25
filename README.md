# VidyaParent - Capstone Project

Panduan instalasi dan cara menjalankan aplikasi **VidyaParent** (Laravel Backend + React Vite Frontend) setelah melakukan `git clone` atau mengunduh ulang repositori.

## Prasyarat Sistem (Prerequisites)

Pastikan perangkat Anda sudah terpasang:

* **PHP** >= 8.2 (disarankan PHP 8.3)
* **Composer**
* **Node.js** & **NPM** (diperlukan jika ingin menjalankan atau melakukan *build* frontend)
* **MySQL / MariaDB** (melalui Laragon, XAMPP, atau Docker)

## Langkah 1: Setup Backend (Laravel)

1. **Masuk ke direktori root Laravel:**
   ```bash
   cd ProjectCapstone
   ```

2. **Install seluruh dependency PHP:**
   ```bash
   composer install
   ```

3. **Konfigurasi file environment (`.env`):**
   Salin file `.env.example` menjadi `.env`, lalu buat *application key* baru:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database:**
   * Buat database baru di MySQL lokal Anda (contoh: `vidya_parent`).
   * Sesuaikan kredensial database pada file `.env`:
     ```env
     DB_CONNECTION=
     DB_HOST=
     DB_PORT=
     DB_DATABASE=vidya_parent
     DB_USERNAME=
     DB_PASSWORD=
     ```

5. **Jalankan Migrasi dan Seeder:**
   Perintah ini akan membuat seluruh struktur tabel dan mengisi data awal (materi, kuis, pertanyaan assessment, screening, dll.):
   ```bash
   php artisan migrate --seed
   ```

6. **Hubungkan Storage Publik (Opsional):**
   ```bash
   php artisan storage:link
   ```

## Langkah 2: Setup & Build Frontend (Agar Tampil di `php artisan serve`)

Secara default, route utama Laravel (`routes/web.php`) diarahkan untuk menampilkan file `public/app.html`. Karena file hasil kompilasi frontend tidak ikut tersimpan di Git, lakukan proses *build* terlebih dahulu agar tampilan antarmuka (UI) dapat diakses langsung dari port Laravel:

1. **Masuk ke direktori `frontend`:**
   ```bash
   cd frontend
   ```

2. **Install dependency Node.js dan lakukan build:**
   ```bash
   npm install
   npm run build
   ```

3. **Salin hasil build ke folder `public` Laravel:**
   Kembali ke folder root `ProjectCapstone`, lalu salin folder `assets` serta file `index.html` menjadi `public/app.html`:
   ```bash
   cd ..
   ```

   * **Untuk pengguna Windows (PowerShell):**
     ```powershell
     Copy-Item "frontend\dist\index.html" "public\app.html" -Force
     Copy-Item "frontend\dist\assets" "public\assets" -Recurse -Force
     ```

   * **Untuk pengguna Linux / macOS / Git Bash:**
     ```bash
     cp frontend/dist/index.html public/app.html
     cp -r frontend/dist/assets public/assets
     ```

> **Catatan:** Langkah build di atas cukup dilakukan **satu kali saja** kecuali Anda melakukan perubahan pada kode sumber di dalam folder `frontend/`.

## Langkah 3: Menjalankan Aplikasi

Dari dalam folder `ProjectCapstone`, jalankan server lokal Laravel:

```bash
php artisan serve
```

Aplikasi kini siap diakses melalui browser atau API client:

* **Tampilan Web (Frontend + Backend):** `http://127.0.0.1:8000`
* **Endpoint Backend API:** `http://127.0.0.1:8000/api/...` (dapat diuji langsung menggunakan Postman)

## Troubleshooting Umum

* **Error `FileNotFoundException: The file "...\public\app.html" does not exist`**
  Terjadi karena hasil build frontend belum disalin ke folder `public/`. Ulangi **Langkah 2** untuk membuat file `public/app.html`, atau langsung akses endpoint API melalui prefix `/api` (contoh: `http://127.0.0.1:8000/api/materi`) jika hanya ingin menguji backend.

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
