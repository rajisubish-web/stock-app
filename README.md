# Stock & Sales (Laravel 11+, PHP 8.2+, MySQL 8+)

1. composer create-project laravel/laravel stock
2. Copy app/, routes/, resources/, database/stock_sales.sql into it (replace existing files)
3. rm database/migrations/0001_01_01_000000_create_users_table.php
4. CREATE DATABASE stock_sales; then import database/stock_sales.sql
5. .env: DB_CONNECTION=mysql, DB_DATABASE, DB_USERNAME, DB_PASSWORD
6. php artisan migrate
7. php artisan serve  ->  /register

Entry order: Products -> Salesmen (managers first) -> Purchases -> Sales -> Advance
