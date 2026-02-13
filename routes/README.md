# API Routes (`routes/api.php`)

This directory defines the API endpoints for the application.

## Route Groups

### 1. Public Routes (Accessible by everyone)
These routes do not require a token.
- `GET /properties`: List properties with filters.
- `GET /properties/{id}`: View property details.
- `GET /categories-list`: Get filters.
- `POST /properties/{id}/rate`: Submit a new rating.

### 2. Admin Routes (Protected)
Requires `Bearer Token` (Sanctum) and `admin` middleware.
- **Auth**: `POST /admin/login`, `POST /logout`.
- **Properties**: Full CRUD (`apiResource`).
- **Media**: `POST /media/reorder` (Reorder images).
- **Management**: Users, Categories, Ratings.
