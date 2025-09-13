# Registration Issue Troubleshooting Guide

## Quick Fix Steps

### 1. Test Database Connection
Visit: `http://localhost/cili-midtermwithdatabase/test_connection.php`

This will:
- ✅ Test database connection
- ✅ Verify users table exists
- ✅ Show table structure
- ✅ Test user insertion
- ✅ Display current users

### 2. Test Registration Process
Visit: `http://localhost/cili-midtermwithdatabase/debug_register.php`

This will:
- ✅ Test the complete registration process
- ✅ Show detailed error messages
- ✅ Display current users in database

### 3. Test API Endpoint
Visit: `http://localhost/cili-midtermwithdatabase/test_api.php`

This will:
- ✅ Test the registration API directly
- ✅ Show JSON input/output
- ✅ Verify API response format

## Common Issues and Solutions

### Issue 1: Database Connection Failed
**Symptoms:** "Database connection failed" error

**Solutions:**
1. Check if XAMPP MySQL is running
2. Verify database credentials in `config/database.php`
3. Ensure database `noteit_db` exists
4. Check if MySQL password is set (update `config/database.php`)

### Issue 2: Users Table Not Found
**Symptoms:** "Users table does not exist" error

**Solutions:**
1. Import `database.sql` in phpMyAdmin
2. Or run the SQL commands manually:
   ```sql
   CREATE DATABASE IF NOT EXISTS noteit_db;
   USE noteit_db;
   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) UNIQUE NOT NULL,
       email VARCHAR(100) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL,
       full_name VARCHAR(100) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
   );
   ```

### Issue 3: Permission Denied
**Symptoms:** "Access denied" or "Permission denied" errors

**Solutions:**
1. Check file permissions (should be readable by web server)
2. Ensure XAMPP is running with proper permissions
3. Check if PHP can write to session directory

### Issue 4: JSON Decode Errors
**Symptoms:** "Invalid JSON" or data not received

**Solutions:**
1. Check browser console for JavaScript errors
2. Verify Content-Type headers
3. Ensure JavaScript is sending proper JSON data

### Issue 5: Session Issues
**Symptoms:** Registration works but login doesn't persist

**Solutions:**
1. Check PHP session configuration
2. Ensure session directory is writable
3. Clear browser cookies and cache

## Debug Information

### Check PHP Error Logs
Location: `C:\xampp\apache\logs\error.log`

### Check MySQL Error Logs
Location: `C:\xampp\mysql\data\*.err`

### Enable PHP Error Display
Add to the top of PHP files:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Manual Database Test

### 1. Connect to MySQL
```bash
mysql -u root -p
```

### 2. Check Database
```sql
SHOW DATABASES;
USE noteit_db;
SHOW TABLES;
DESCRIBE users;
```

### 3. Test Insert
```sql
INSERT INTO users (username, email, password, full_name) 
VALUES ('test', 'test@example.com', '$2y$10$test', 'Test User');
SELECT * FROM users;
```

## Browser Developer Tools

### 1. Open Developer Tools (F12)
### 2. Check Console Tab for JavaScript errors
### 3. Check Network Tab for failed requests
### 4. Check Application Tab for session storage

## File Structure Verification

Ensure these files exist and are accessible:
```
cili-midtermwithdatabase/
├── index.html
├── script.js
├── styles.css
├── config/database.php
├── auth/register.php
├── auth/login.php
├── auth/logout.php
├── auth/check_session.php
├── api/notes.php
├── api/user.php
└── database.sql
```

## Contact Support

If issues persist:
1. Run all test files and note the results
2. Check error logs
3. Provide specific error messages
4. Include browser console output
