# Login System Documentation

## Overview
The login system has been updated to provide secure authentication for both users and administrators.

## Files Structure

### Main Login Files
- `login.php` - Main login page (handles both users and admins)
- `user_login.php` - User-specific login (alternative)
- `user_login.html` - User login form (HTML only)
- `admin_login.html` - Admin login form (HTML only)
- `admin_authenticate.php` - Admin authentication handler

### Security Features
- ✅ SQL injection protection using prepared statements
- ✅ Password hashing support (with backward compatibility)
- ✅ Consistent session management
- ✅ Input validation and sanitization

## Session Variables

### User Sessions
- `$_SESSION['user_id']` - User's database ID
- `$_SESSION['username']` - User's username

### Admin Sessions
- `$_SESSION['admin_id']` - Admin's database ID
- `$_SESSION['admin']` - Admin's username
- `$_SESSION['admin_name']` - Admin's username (legacy)

## Password Security

### Current Implementation
The system supports both hashed and plain text passwords for smooth transition:
```php
if (password_verify($password, $stored_password) || $password === $stored_password)
```

### To Upgrade to Full Security
1. Run `hash_passwords.php` to hash all existing passwords
2. Update login files to use only `password_verify()`

## Usage Instructions

### For Users
1. Navigate to `login.php` or `user_login.html`
2. Enter username and password
3. System redirects to `user_dashboard.php` on success

### For Admins
1. Navigate to `admin_login.html`
2. Enter admin credentials
3. System redirects to `admin_dashboard.php` on success

## Security Recommendations

1. **Run the password hashing script**: Execute `hash_passwords.php` once to secure all passwords
2. **Remove plain text fallback**: After hashing, remove the `|| $password === $stored_password` part
3. **Use HTTPS**: Ensure SSL/TLS encryption for production
4. **Regular updates**: Keep PHP and database systems updated

## Troubleshooting

### Common Issues
- **Session not persisting**: Check if `session_start()` is called before any output
- **Redirect loops**: Ensure proper session variable checks in protected pages
- **Password not working**: Verify password hashing status and database connection

### Database Requirements
- `users` table with columns: `id`, `username`, `password`
- `admins` table with columns: `id`, `username`, `password`
- Password column should be VARCHAR(255) to accommodate hashed passwords

