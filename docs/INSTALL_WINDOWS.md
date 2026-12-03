# Setup on Windows (XAMPP + PowerShell)

1. Start **Apache** and **MySQL** in the XAMPP Control Panel, create an empty database `school_hub`
   (phpMyAdmin -> Databases -> collation `utf8mb4_unicode_ci`).
2. In a fresh Laravel 12 project (or after `git restore . ; git clean -fd` on the skeleton):
   ```powershell
   composer require spatie/laravel-permission maatwebsite/excel barryvdh/laravel-dompdf
   php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
   ```
3. Extract `school-hub-app.zip` INTO the project folder (overwrite when asked).
4. `.env`: `DB_CONNECTION=mysql`, `DB_DATABASE=school_hub`, `DB_USERNAME=root`, empty `DB_PASSWORD`.
5. ```powershell
   php artisan migrate:fresh --seed
   npm install
   npm run dev          # terminal 1
   php artisan serve    # terminal 2
   ```
6. Open http://127.0.0.1:8000 and sign in with `admin@schoolhub.test` / `password`.
