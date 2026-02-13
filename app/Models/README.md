# Application Models

This directory contains the Eloquent ORM models representing the database tables.

## Key Models

- **`Property.php`**:
    - The main entity.
    - **Features**: Translatable (title, description), Filterable (scopeFilter).
    - **Relations**: Belongs to `Category`, Has Many `PropertyMedia`, Has One `PropertyLocation`.
    
- **`Category.php`**:
    - Represents property types (Villa, Apartment).
    - **Features**: Translatable (name).

- **`User.php`**:
    - Represents system admins/owners.
    - Uses Sanctum for API tokens.

- **`PropertyMedia.php`**: Stores images/videos linked to properties.

- **`PropertyLocation.php`**: Stores address details for properties.

- **`Rating.php`**: Stores user reviews and ratings.
