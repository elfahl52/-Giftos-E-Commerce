# Laravel E-Commerce Platform

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<p align="center">
  A modern, feature-rich e-commerce platform built with Laravel 12, Tailwind CSS, and Alpine.js
</p>

## 📋 Table of Contents

- [About](#about)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Installation](#installation)
- [Running the Application](#running-the-application)
- [API Routes](#api-routes)
- [License](#license)

## 🎯 About

This is a complete e-commerce platform that provides a seamless shopping experience with:
- 📦 Comprehensive product catalog with categories
- 🔐 Secure user authentication and authorization using Laravel Breeze
- 🛒 Session-based shopping cart and order management
- 💵 Cash on Delivery (COD) payment processing
- ⭐ Product reviews and ratings system with admin moderation
- 📊 Admin dashboard for comprehensive management
- 📱 Responsive design for all devices

## ✨ Features

### Customer Features
- 🔍 **Product Browsing**: Search and filter products by category
- 🛒 **Shopping Cart**: Add/remove items and manage quantities (session-based)
- 👤 **User Accounts**: Create accounts, manage profiles, and view order history
- 💳 **Checkout**: Secure checkout process with Cash on Delivery (COD) payment
- ⭐ **Product Reviews**: Rate and review purchased products (one review per product)
- 📦 **Order Tracking**: View order status and payment information

### Admin Features
- 📦 **Product Management**: Create, edit, and delete products
- 🏷️ **Category Management**: Manage product categories
- 📋 **Order Management**: View and update order statuses
- 💬 **Review Moderation**: Approve/reject customer reviews
- 👥 **User Management**: Manage customer accounts and roles
- 📊 **Dashboard**: Analytics and statistics overview

## 🛠 Tech Stack

### Backend
- 🐘 **PHP 8.2+** - Programming language
- 🎨 **Laravel 12.0+** - PHP web framework
- 🗄️ **MySQL** - Database
- 🔑 **Laravel Breeze** - Authentication scaffolding

### Frontend
- 🎨 **Tailwind CSS 3.1+** - Utility-first CSS framework
- ⚡ **Alpine.js 3.4+** - Lightweight JavaScript framework
- ⚡ **Vite 7.0+** - Next-generation build tool
- 🔌 **Laravel Vite Plugin** - Build integration

### Development Tools
- 🧪 **PHPUnit 11.5+** - Testing framework
- 🎲 **Faker PHP** - Data generation for seeding
- 🎭 **Mockery** - Mocking library
- 🧹 **Laravel Pint** - Code style fixer
- 📋 **Laravel Pail** - Log monitoring
- 💻 **Laravel Tinker** - REPL for Laravel

## � Database Models

- **User**: Authentication with roles (customer/admin)
- **Product**: Catalog items with categories and reviews
- **Category**: Product categorization
- **Order**: Customer orders with COD payment
- **OrderItem**: Order line items
- **Review**: Product ratings with admin moderation

## 🚀 Installation

### Prerequisites
- 🐘 PHP 8.2 or higher
- 📦 Composer
- 🟢 Node.js 18+ and npm
- 🗄️ MySQL 8.0+
- 📚 Git

### Steps

1. **📥 Clone the repository**
   ```bash
   git clone <repository-url>
   cd Ecommerce
   ```

2. **📦 Install PHP dependencies**
   ```bash
   composer install
   ```

3. **🟢 Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **⚙️ Setup environment file**
   ```bash
   cp .env.example .env
   ```

5. **🔑 Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **🗄️ Configure database**
   - Edit `.env` file and set your MySQL credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecommerce
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. **🔄 Run migrations**
   ```bash
   php artisan migrate
   ```

8. **🌱 Seed database (optional)**
   ```bash
   php artisan db:seed
   ```


## 🏃 Running the Application

### Development
```bash
php artisan serve
npm run dev
```

### Production
```bash
npm run build
php artisan optimize:clear
```

## 🛣 Key Routes

- 🏠 `/` - Homepage
- 📦 `/products` - Product catalog
- � `/register`, `/login` - Authentication
- 🛒 `/cart` - Shopping cart
- 💳 `/checkout` - Order placement
-  `/orders` - Order history
- � `/admin/*` - Admin dashboard (CRUD for products, categories, orders, users, reviews)

## ✅ Testing
```bash
composer test
```

## 👨‍💻 Developer

**Khaled Elfahl** - Fullstack Developer

## 📝 License

This project is open-sourced software licensed under the MIT license.
