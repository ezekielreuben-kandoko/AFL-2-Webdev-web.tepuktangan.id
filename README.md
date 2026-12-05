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

## Instalasi

### 1. Clone repository

```bash
git clone https://github.com/ezekielreuben-kandoko/AFL-2-Webdev-web.tepuktangan.id.git
cd AFL-2-Webdev-web.tepuktangan.id
```

### 2. Install dependency PHP

```bash
composer install
```

### 3. Siapkan file environment

```bash
cp .env.example .env
```

### 4. **BUAT GOOGLE DRIVE API KEY (WAJIB)**

Sebelum menjalankan aplikasi, Anda **harus** membuat Google Drive API Key terlebih dahulu:

1. Buka [Google Cloud Console](https://console.cloud.google.com/projectselector2/apis/dashboard?supportedpurview=project)
2. Pilih atau buat proyek baru
3. Aktifkan **Google Drive API** di dalam proyek tersebut
4. Buat **API Key** (Credentials → Create credentials → API key)
5. Salin API Key yang dihasilkan

### 5. Isi API Key di `.env`

Buka file `.env` dengan editor teks, lalu cari **baris ke-65**:

```env
GOOGLE_DRIVE_API_KEY=
```

Isi dengan API Key yang baru dibuat:

```env
GOOGLE_DRIVE_API_KEY=AIzaSyABCONTOHAPIKEY1234567890xyz
```

### 6. Generate application key

```bash
php artisan key:generate
```

### 7. Jalankan migrasi database (opsional)

```bash
php artisan migrate --seed
```

### 8. Jalankan aplikasi

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser untuk memulai.

## Lisensi

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).