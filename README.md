# 📘 Simple Blog API Documentation

## 📋 Overview

A fully functional Simple Blog API built with Laravel featuring posts, categories, comments, and user authentication using Laravel Sanctum.

---

## 🚀 Features

* ✅ User Authentication (Register, Login, Logout)
* ✅ CRUD Operations for Blog Posts
* ✅ Categories Management
* ✅ Comments System
* ✅ Pagination Support
* ✅ Slug-based URLs
* ✅ Guest Read-Only Access
* ✅ Form Request Validation
* ✅ Consistent JSON Response Format
* ✅ Error Handling

---

## 🔧 Prerequisites

* PHP >= 8.4.11
* Composer
* MySQL >= 8.4.3
* Laragon / XAMPP (Windows)

---

## 📦 Installation

### **1. Clone & Setup Project**

```bash
git clone <repository-url>
cd blog-api
```

```bash
composer create-project laravel/laravel blog-api
cd blog-api
```

### **2. Install Sanctum**

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### **3. Configure Environment**

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` database config:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_api
DB_USERNAME=root
DB_PASSWORD=
```

Update `.env` session config:

```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SANCTUM_STATEFUL_DOMAINS=localhost:8000
SESSION_DOMAIN=localhost
```

### **4. Run Migrations & Seeders**

```bash
php artisan migrate
php artisan db:seed
```

### **5. Start Development Server**

```bash
php artisan serve
```

Server available at: **[http://localhost:8000](http://localhost:8000)**

---

## 🔐 Authentication

All protected endpoints require:

```
Authorization: Bearer {token}
```

### **Register User**

```http
POST /api/register
Content-Type: application/json
{
  "name": "User 3",
  "email": "user3@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

### **Login**

```http
POST /api/login
{
  "email": "user3@example.com",
  "password": "password"
}
```

### **Logout**

```http
POST /api/logout
Authorization: Bearer {token}
```

---

## 📊 API Endpoints

### **🌍 Public Endpoints (No Auth Required)**

#### **Get All Posts**

```http
GET /api/posts
```

**Query Params:**

* `page` – optional
* `category_id` – optional

#### **Get Post by Slug**

```http
GET /api/posts/{slug}
```

#### **Get Categories**

```http
GET /api/categories
```

#### **Get Posts by Category**

```http
GET /api/categories/{id}/posts
```

---

### **🔒 Protected Endpoints (Require Token)**

#### **Get Current Authenticated User**

```http
GET /api/user
Authorization: Bearer {token}
```

#### **Create Post**

```http
POST /api/posts
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Post Title",
  "content": "Post content here...",
  "category_id": 1,
  "slug": "custom-slug"
}
```

#### **Update Post**

```http
PUT /api/posts/{id}
Authorization: Bearer {token}

{
  "title": "Updated Title",
  "content": "Updated content..."
}
```

#### **Delete Post**

```http
DELETE /api/posts/{id}
Authorization: Bearer {token}
```

#### **Add Comment**

```http
POST /api/posts/{id}/comments
Authorization: Bearer {token}

{
  "body": "Your comment here..."
}
```

#### **Delete Comment**

```http
DELETE /api/comments/{id}
Authorization: Bearer {token}
```

---

## 📝 Response Format

### **Success Response**

```json
{
  "success": true,
  "message": "Posts retrieved successfully",
  "data": {
    "data": [],
    "pagination": {
      "current_page": 1,
      "last_page": 2,
      "per_page": 10,
      "total": 20
    }
  }
}
```

### **Error Response**

```json
{
  "success": false,
  "message": "Unauthorized",
  "data": null
}
```

---

## 🗄️ Database Schema

### **Users**

* id, name, email, email_verified_at, password, remember_token, timestamps

### **Categories**

* id, name, slug, timestamps

### **Posts**

* id, user_id, category_id, title, slug, content, published_at, timestamps

### **Comments**

* id, post_id, user_id, body, timestamps

---

## 🔗 Relationships

* User → hasMany → Posts
* User → hasMany → Comments
* Category → hasMany → Posts
* Post → belongsTo → User
* Post → belongsTo → Category
* Post → hasMany → Comments
* Comment → belongsTo → User
* Comment → belongsTo → Post

---

## 🧪 Testing (Postman Ready)

### **Preloaded Seed Data**

* **User 1** → `user1@example.com` / `password`
* **User 2** → `user2@example.com` / `password`
* 26 Categories
* 20 Posts
* 60 Comments

### **Testing Flow**

1. Test public endpoints
2. Login to get token
3. Set token in Postman environment
4. Test protected CRUD routes

---

## ⚠️ Error Codes

| Code | Meaning          |
| ---- | ---------------- |
| 200  | Success          |
| 201  | Created          |
| 400  | Bad Request      |
| 401  | Unauthorized     |
| 403  | Forbidden        |
| 404  | Not Found        |
| 422  | Validation Error |
| 500  | Server Error     |

---

## 📋 Validation Rules

### **Posts**

* title: required, max:255
* content: required
* category_id: required, exists
* slug: optional, unique

### **Comments**

* body: required, max:1000

### **User Registration**

* name: required
* email: required, unique
* password: confirmed, min:8

---

## 📁 Project Structure

```
blog-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Models/
│   └── Providers/
├── database/
│   ├── migrations/
│   └── seeders/
└── routes/
    └── api.php
```

---

## 🛠️ Troubleshooting

### **Common Fixes**

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan migrate:fresh --seed
php artisan key:generate
```

---

## 📄 License

Open-source for educational use.

---

## 🎯 Checklist

* ✔ Laravel Sanctum
* ✔ Public/Guest endpoints
* ✔ Request validation
* ✔ API resources
* ✔ CRUD Posts
* ✔ Comments system
* ✔ Categories management
* ✔ Slug URLs
* ✔ Pagination
* ✔ Error handling
* ✔ Postman ready