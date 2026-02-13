# Istanbul Villas - Project Report

## 1. Project Overview
**Project Name**: Istanbul Villas (istanbulviillas.com)
**Website**: [istanbulviillas.com](https://istanbulviillas.com)
**Core Functionality**: A comprehensive Real Estate Exhibition system powered by a Laravel API backend and consumed by a React frontend. The system allows for listing properties (Villas, Apartments, etc.) with advanced filtering, multi-language support, and a dedicated administration panel.

## 2. Technical Architecture
- **Backend Framework**: Laravel (PHP)
- **Frontend Consuming**: React (via API)
- **API Authentication**: Laravel Sanctum (Token-based)
- **Database**: MySQL (inferred) with Eloquent ORM
- **Localization**: Astrotomic Translatable (supports AR, EN, TR)

## 3. Key Features & Solutions

### A. Public Real Estate Exhibition (Client Side)
- **Property Listing**: Users can view a list of available properties.
- **Advanced Filtering**:
    - Filter by **Category** (e.g., Villa, Apartment).
    - Filter by **Price Range** (Daily, Monthly, Yearly).
    - Filter by **Location** (Search in Address).
    - **Text Search** in Title/Description across languages.
- **Property Details**:
    - Multi-language titles and descriptions.
    - High-quality media (Images, Videos).
    - Location details.
    - User Ratings & Reviews.

### B. Admin Panel (Management Side)
- **Secure Authentication**: Admin login/logout via Sanctum.
- **Property Management (CRUD)**:
    - Create, Read, Update, Delete properties.
    - Toggle visibility (`is_active`).
- **Media Management**:
    - Upload multiple images/videos.
    - **Reorder** media items for custom display order.
    - Manage "Certificates" or "Security" related media.
- **Category Management**: Manage property types (translatable).
- **User/Owner Management**: Manage system users.
- **Ratings Management**: Moderate user reviews (hide/show).

## 4. Technical Implementation Details

### Database & Models
- **`Property`**: The central entity.
    - Uses `Translatable` trait for multi-language content (`title`, `description`).
    - Relationships: `belongsTo(User)`, `belongsTo(Category)`, `hasMany(PropertyMedia)`, `hasOne(PropertyLocation)`.
    - Scopes: `scopeActive`, `scopeFilter` (encapsulates complex filtering logic).
- **`Category`**: Supports translation for category names.
- **`User`**: Handled via standard Laravel auth, likely with roles for 'Admin'.

### API Structure (`routes/api.php`)
- **Public Endpoints**:
    - `GET /properties`: List with filters.
    - `GET /properties/{id}`: Detail view.
    - `POST /properties/{id}/rate`: Submit review.
- **Admin Endpoints** (Protected by `auth:sanctum` & `admin` middleware):
    - `apiResource('properties')`: Full CRUD.
    - `POST /media/reorder`: Custom sorting logic for images.
    - `apiResource('users')`, `apiResource('categories')`.

### Configuration & Services
- **Authentication**: Configured in `config/auth.php` and `config/sanctum.php`.
- **Localization**: Configured via `config/translatable.php`.
- **Media Storage**: Uses Laravel's Storage system (likely `public` disk).

## 5. Security & Best Practices
- **Middleware**: Custom `admin` middleware ensures only authorized personnel access the dashboard.
- **Sanitization**: API inputs are validated (implied by standard Laravel practices).
- **Environment**: Sensitive keys (DB credentials, APP_KEY) are stored in `.env` (not committed to repo).

## 6. Conclusion
This project is a robust, scalable solution for a real estate business, prioritizing ease of management for admins and a seamless, localized experience for end-users.
