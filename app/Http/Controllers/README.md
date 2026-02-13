# Http Controllers Documentation

This directory contains the controllers that handle the API logic.

## Structure

- **`Api/`**: Contains all API-related controllers.
    - **`PublicPropertyController.php`**: Handles public-facing requests (listing properties, showing details, filtering).
    - **`Admin/`**: Contains controllers for the secure Admin Panel.
        - **`AuthController.php`**: Handles Admin Login/Logout.
        - **`PropertyController.php`**: Manages Property CRUD operations and Media.
        - **`CategoryController.php`**: Manages Categories.
        - **`UserController.php`**: Manages Users/Owners.
        - **`RatingController.php`**: Moderates reviews.
