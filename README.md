# Istanbul Villas - Real Estate API

![Istanbul Villas](https://istanbulviillas.com/assets/images/logo.png)

**Website**: [istanbulviillas.com](https://istanbulviillas.com)

## Overview
Istanbul Villas is a premium Real Estate Exhibition system designed to showcase luxury properties (Villas, Apartments) in Istanbul. This repository contains the **Laravel API** backend which serves a React frontend application. It provides a robust Content Management System (CMS) for administrators and a seamless, localized browsing experience for clients.

## Key Features
- **Public Exhibition**: Browse properties with advanced filtering (Price, Location, Category).
- **Multi-Language Support**: Fully localized content (Arabic, English, Turkish).
- **Admin Panel API**: Secure backend for managing properties, users, and settings.
- **Media Management**: Upload, reorder, and manage high-quality property images/videos.
- **User Reviews**: Clients can rate properties; Admins can moderate reviews.

## Technical Stack
- **Framework**: [Laravel 10+](https://laravel.com)
- **Authentication**: Laravel Sanctum (Token-based)
- **Database**: MySQL
- **Localization**: `astrotomic/laravel-translatable`

## Getting Started

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL

### Installation
1. **Clone the repository**
   ```bash
   git clone https://github.com/AbdAlmjed963/istanbulviilas-back-laravel.git
   cd laravel
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   # Update .env with your database credentials
   ```

4. **Generate Key**
   ```bash
   php artisan key:generate
   ```

5. **Migrate & Seed**
   ```bash
   php artisan migrate --seed
   ```

6. **Serve**
   ```bash
   php artisan serve
   ```

## Documentation
For more detailed information about the project structure and logic, please refer to the following internal documentation:

- **[Project Report & Architecture](./PROJECT_REPORT.md)** (Full Technical Deep Dive)
- **[API Routes](./routes/README.md)**
- **[Application Logic](./app/README.md)**
- **[Models & Database](./app/Models/README.md)**

## License
The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
