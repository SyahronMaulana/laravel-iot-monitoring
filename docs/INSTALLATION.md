# Installation

## Requirements

- PHP 8.3+ recommended
- Composer
- MySQL 8+
- Laravel 12

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Default accounts:

- Admin: `admin@urecel.local` / `password`
- Operator: `operator@urecel.local` / `password`

## MySQL

Buat database:

```sql
CREATE DATABASE urecel_foam_monitoring CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Pastikan `.env` berisi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urecel_foam_monitoring
DB_USERNAME=root
DB_PASSWORD=
```

## Notes

UI memakai Bootstrap 5 dan Chart.js via CDN, sehingga tidak wajib menjalankan `npm run dev` untuk memakai dashboard.
Endpoint REST dapat langsung dipanggil ESP32 Master setelah server Laravel aktif.
