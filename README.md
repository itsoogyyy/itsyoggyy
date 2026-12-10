# Campus Supply Inventory — Refactor Rescue Starter (ITE 116)

Laravel 13 · PHP 8.3+ · SQLite · Tailwind CSS 4 + Vite (ships with Laravel)

This app **works**. You can list, view, add, edit, and delete products.
It is also a mess. Your job in this lab is to clean it up **without changing
what it does**.

These are the app's files, placed in the folders they belong to. This is
**not** a full Laravel project — copy the files into a fresh one.

## Setup

1. Create a project (choose **Starter kit: None**, **Database: SQLite**):

       laravel new inventory-app
       cd inventory-app

2. Copy these files into the matching folders. Replace the existing
   `routes/web.php` and `database/seeders/DatabaseSeeder.php`:

       app/Models/Product.php
       app/Http/Controllers/ProductController.php
       database/migrations/2026_01_01_000000_create_products_table.php
       database/seeders/DatabaseSeeder.php
       routes/web.php
       resources/views/products/index.blade.php
       resources/views/products/show.blade.php
       resources/views/products/create.blade.php
       resources/views/products/edit.blade.php

3. Create the table, load the sample products, and start the server:

       php artisan migrate --seed
       php artisan serve

4. Open http://127.0.0.1:8000 — it redirects to /products.

Need a clean start at any point? This drops every table and reloads the
8 sample products:

    php artisan migrate:fresh --seed

## Rules for this lab

- Run the **Behavior Checklist** on your worksheet *before* you change
  anything. That is your baseline.
- Change one thing at a time, then refresh the browser.
- When you finish, the checklist results must match your baseline.
