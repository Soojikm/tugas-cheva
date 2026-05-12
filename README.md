# Laravel Study Group API

REST API sederhana menggunakan Laravel 11 dengan JWT Authentication, CRUD Product, dan relasi Eloquent Category-Product.

---

# Features

- JWT Authentication
- Register & Login API
- Protected Route dengan JWT
- CRUD Product
- Relasi Category dan Product
- Search Product
- Pagination
- Validation Request
- JSON Exception Handler
- Eager Loading Relation

---

# Requirements

- PHP >= 8.2
- Composer
- MySQL / PostgreSQL
- Git

---

# Installation

Clone repository:

```bash
git clone <repository-url>
```

Masuk ke folder project:

```bash
cd laravel-studygroup-api
```

Install dependency:

```bash
composer install
```

Copy file env:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

---

# Environment Setup

Atur database di file `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_studygroup_api
DB_USERNAME=root
DB_PASSWORD=
```

---

# JWT Setup

Install JWT package:

```bash
composer require tymon/jwt-auth
```

Publish JWT config:

```bash
php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"
```

Generate JWT secret:

```bash
php artisan jwt:secret
```

---

# Migration

Jalankan migration:

```bash
php artisan migrate
```

---

# Seeder

Jalankan seeder category:

```bash
php artisan db:seed
```

Seeder akan membuat beberapa category default:
- Elektronik
- Fashion
- Makanan
- Minuman
- Olahraga

---

# Run Project

```bash
php artisan serve
```

Base URL:

```text
http://localhost:8000
```

---

# Authentication

Gunakan JWT token pada header request:

```text
Authorization: Bearer TOKEN_KAMU
```

---

# API Endpoints

# Auth

## Register

Endpoint:

```http
POST /api/auth/register
```

Request Body:

```json
{
  "name": "Will",
  "email": "will@mail.com",
  "password": "12345678"
}
```

Response:

```json
{
  "message": "Register berhasil",
  "user": {
    "id": 1,
    "name": "Will",
    "email": "will@mail.com"
  },
  "token": "jwt_token",
  "token_type": "bearer"
}
```

---

## Login

Endpoint:

```http
POST /api/auth/login
```

Request Body:

```json
{
  "email": "will@mail.com",
  "password": "12345678"
}
```

Response:

```json
{
  "message": "Login berhasil",
  "user": {
    "id": 1,
    "name": "Will",
    "email": "will@mail.com"
  },
  "token": "jwt_token",
  "token_type": "bearer"
}
```

---

## Get Current User

Endpoint:

```http
GET /api/auth/me
```

Headers:

```text
Authorization: Bearer TOKEN_KAMU
```

Response:

```json
{
  "message": "Data user berhasil diambil",
  "user": {
    "id": 1,
    "name": "Will",
    "email": "will@mail.com"
  }
}
```

---

## Logout

Endpoint:

```http
POST /api/auth/logout
```

Response:

```json
{
  "message": "Logout berhasil"
}
```

---

# Product API

## Get Products

Endpoint:

```http
GET /api/products
```

Support query:

```text
?search=laptop
?page=1
?include=category
```

Example:

```http
GET /api/products?include=category
```

Response:

```json
{
  "message": "Data product berhasil diambil",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "name": "Laptop ASUS",
        "description": "Laptop gaming",
        "price": 15000000,
        "stock": 5,
        "category": {
          "id": 1,
          "name": "Elektronik"
        }
      }
    ]
  }
}
```

---

## Create Product

Endpoint:

```http
POST /api/products
```

Request Body:

```json
{
  "name": "Laptop ASUS",
  "description": "Laptop gaming",
  "price": 15000000,
  "stock": 5,
  "internal_note": "Gudang A",
  "category_id": 1
}
```

Response:

```json
{
  "message": "Product berhasil dibuat",
  "data": {
    "id": 1,
    "name": "Laptop ASUS"
  }
}
```

---

## Get Product Detail

Endpoint:

```http
GET /api/products/1
```

Response:

```json
{
  "message": "Detail product berhasil diambil",
  "data": {
    "id": 1,
    "name": "Laptop ASUS",
    "category": {
      "id": 1,
      "name": "Elektronik"
    }
  }
}
```

---

## Update Product

Endpoint:

```http
PUT /api/products/1
```

Request Body:

```json
{
  "name": "Laptop Lenovo",
  "description": "Updated",
  "price": 12000000,
  "stock": 10,
  "internal_note": "Gudang B",
  "category_id": 1
}
```

Response:

```json
{
  "message": "Product berhasil diupdate"
}
```

---

## Delete Product

Endpoint:

```http
DELETE /api/products/1
```

Response:

```json
{
  "message": "Product berhasil dihapus"
}
```

---

# Error Response

## Validation Error

```json
{
  "message": "Validasi gagal",
  "errors": {
    "email": [
      "The email field is required."
    ]
  }
}
```

Status Code:

```text
422 Unprocessable Entity
```

---

## Unauthorized

```json
{
  "message": "Unauthorized"
}
```

Status Code:

```text
401 Unauthorized
```

---

## Endpoint Not Found

```json
{
  "message": "Endpoint tidak ditemukan"
}
```

Status Code:

```text
404 Not Found
```

---

# Testing API

Gunakan:
- Postman
- Thunder Client
- Insomnia

Tambahkan header:

```text
Accept: application/json
Authorization: Bearer TOKEN_KAMU
```

---

# Author

Wildan Bugi Rivansyah