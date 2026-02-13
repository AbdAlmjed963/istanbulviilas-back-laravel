# Database Structure

This directory manages the database schema and data seeding.

## Contents

- **`migrations/`**: PHP files that create the database tables.
    - Defines schema for `users`, `properties`, `categories`, `property_translations`, etc.
    
- **`seeders/`**: Classes to populate the database with initial or dummy data.
    - Use `DatabaseSeeder` to run all seeders.

- **`factories/`**: Defines the structure of fake data for testing/seeding.
