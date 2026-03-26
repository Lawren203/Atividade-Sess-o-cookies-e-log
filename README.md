# PHP Login System

This is a simple PHP login system with user sessions, cookies for remembering users, database storage, and access logging.

## Features

- User authentication with email and password
- Session management to keep users logged in
- "Remember me" functionality using cookies and tokens
- SQLite database for user storage
- Access logging for login attempts and page accesses

## Setup

1. Ensure PHP is installed on your system (version 7.0 or higher recommended).
2. Run the setup script to create the database and sample user:
   ```
   php setup.php
   ```
   This will create a sample user: `user@example.com` with password `password`.

3. Start the PHP built-in server:
   ```
   php -S localhost:8000
   ```

4. Open your browser and go to `http://localhost:8000/index.php`

## Usage

- Access `index.php` to see the login form or welcome message.
- Login with the sample credentials or add more users to the database.
- Check the "Remember me" box to stay logged in for 30 days.
- View logs in `logs/access.log`.

## Files

- `config.php`: Configuration constants
- `db.php`: Database connection
- `setup.php`: Database setup script
- `log.php`: Logging function
- `index.php`: Main page with login form or welcome
- `login.php`: Login processing
- `logout.php`: Logout functionality
- `users.db`: SQLite database (created by setup.php)
- `logs/access.log`: Access log file

## Security Notes

This is a basic implementation for demonstration purposes. In production:
- Use HTTPS
- Implement proper password policies
- Add CSRF protection
- Use secure session settings
- Regularly rotate remember tokens