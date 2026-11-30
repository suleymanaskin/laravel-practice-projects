# Laravel Eloquent Relationships

A Laravel 12 course project exploring relational database tables, Eloquent models, migrations, factories, and seed data.

## Topics covered

- One-to-one relationship: `User` and `Profile`
- One-to-many relationships: `User` and `Post`, `Post` and `Comment`, `Category` and `Post`
- Many-to-many relationship: `User` and `Role` through `role_user`
- Eloquent model relationship methods
- Database migrations and model factories
- Database seeding with related sample records
- A schema-only SQL export in `iliskiselvt2.sql`

## Reference snippets

The `reference-snippets/` folder contains the separately supplied model and migration PHP files. These are reference materials for the same learning topic, not a separate runnable Laravel application.

## Database note

The SQL export has been kept as schema-only: sample `INSERT` records and the local SQLite database file are not included. Use the Laravel migrations and seeder to create a local practice database.

## Run locally

Use the setup instructions in the repository's main README. Run Composer and npm commands from this project folder.
