CREATE DATABASE IF NOT EXISTS laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laravel;

CREATE TABLE IF NOT EXISTS tbl_admin (
  admin_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_email VARCHAR(255) NOT NULL UNIQUE,
  admin_password VARCHAR(255) NOT NULL,
  admin_name VARCHAR(255) NOT NULL,
  admin_phone VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS tbl_category_product (
  category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_product_keywords VARCHAR(255) NULL,
  category_name VARCHAR(255) NOT NULL,
  slug_category_product VARCHAR(255) NOT NULL UNIQUE,
  category_desc TEXT NULL,
  category_status INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS tbl_brand (
  brand_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  brand_name VARCHAR(255) NOT NULL,
  brand_slug VARCHAR(255) NOT NULL UNIQUE,
  brand_desc TEXT NULL,
  brand_status INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

-- Admin account should be created with the Laravel seeder so its password is hashed:
-- php artisan db:seed --class=AdminSeeder
