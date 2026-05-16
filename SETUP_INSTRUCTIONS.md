# Hotel Reservation System - Setup Instructions

## Database Setup

1. Open phpMyAdmin or your MySQL client
2. Import the `database_setup.sql` file OR run the SQL commands manually
3. This will create:
   - Database: `vacal_ci3`
   - Table: `users` (for user authentication)
   - Table: `ci_sessions` (for session management)

## Configuration

The system is already configured with:
- Base URL: `http://localhost/noel_system/`
- Database: `vacal_ci3`
- Default route: Login page

## Access the System

1. Start your Apache and MySQL servers (XAMPP/WAMP)
2. Open your browser and go to: `http://localhost/noel_system/`
3. You should see the login page

## Available URLs

- Login: `http://localhost/noel_system/auth/login`
- Register: `http://localhost/noel_system/auth/register`
- Dashboard: `http://localhost/noel_system/dashboard` (requires login)
- Logout: `http://localhost/noel_system/auth/logout`

## Features

- User Registration with validation
- User Login with password hashing
- Session management
- Protected dashboard
- Logout functionality

## Troubleshooting

If you get a 404 error:
1. Make sure mod_rewrite is enabled in Apache
2. Check that .htaccess file exists in the root directory
3. Verify the base_url in `application/config/config.php` matches your setup
4. Ensure the database is created and tables exist

If you get session errors:
1. Make sure `application/cache/` folder has write permissions (chmod 777)
