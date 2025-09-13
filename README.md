# NoteIt - Personal Note Taking App with Database

A modern, responsive note-taking web application with user authentication and database integration.

## Features

### 🔐 User Authentication
- User registration and login
- Secure password hashing
- Session management
- User profile management

### 📝 Note Management
- Create, read, update, and delete notes
- Color-coded notes (6 different colors)
- Real-time note updates
- User-specific notes

### 👤 User Profile
- View user information
- Edit profile details
- Statistics dashboard (total notes, notes today, colors used)
- Member since date

### 🎨 Modern UI/UX
- Responsive design (mobile, tablet, desktop)
- Beautiful gradient backgrounds
- Glass-morphism design elements
- Smooth animations and transitions
- Modal dialogs for forms

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache (XAMPP)

## Installation & Setup

### Prerequisites
- XAMPP (Apache + MySQL + PHP)
- Web browser (Chrome, Firefox, Safari, Edge)

### Step 1: Setup Database
1. Start XAMPP and ensure Apache and MySQL are running
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Import the `database.sql` file or run the SQL commands manually
4. The database `noteit_db` will be created with sample data

### Step 2: Configure Database Connection
1. Edit `config/database.php` if needed:
   ```php
   private $host = 'localhost';
   private $db_name = 'noteit_db';
   private $username = 'root';
   private $password = ''; // Your MySQL password
   ```

### Step 3: Deploy Application
1. Copy all files to your XAMPP htdocs directory:
   ```
   C:\xampp\htdocs\cili-midtermwithdatabase\
   ```

2. Access the application:
   ```
   http://localhost/cili-midtermwithdatabase/
   ```

## Default Login Credentials

For testing purposes, a demo user is created:
- **Username**: `demo_user`
- **Email**: `demo@example.com`
- **Password**: `password123`

## File Structure

```
cili-midtermwithdatabase/
├── index.html              # Main application file
├── styles.css              # CSS styles
├── script.js               # JavaScript functionality
├── database.sql            # Database schema
├── config/
│   └── database.php        # Database configuration
├── auth/
│   ├── login.php           # Login endpoint
│   ├── register.php        # Registration endpoint
│   ├── logout.php          # Logout endpoint
│   └── check_session.php   # Session validation
└── api/
    ├── notes.php           # Notes CRUD operations
    └── user.php            # User profile operations
```

## API Endpoints

### Authentication
- `POST /auth/login.php` - User login
- `POST /auth/register.php` - User registration
- `POST /auth/logout.php` - User logout
- `GET /auth/check_session.php` - Check session status

### Notes
- `GET /api/notes.php` - Get all user notes
- `POST /api/notes.php` - Create new note
- `PUT /api/notes.php` - Update existing note
- `DELETE /api/notes.php` - Delete note

### User Profile
- `GET /api/user.php` - Get user profile and stats
- `PUT /api/user.php` - Update user profile

## Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session-based authentication
- User-specific data isolation
- Input validation and sanitization

## Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check if MySQL is running in XAMPP
   - Verify database credentials in `config/database.php`
   - Ensure database `noteit_db` exists

2. **Session Issues**
   - Check if PHP sessions are enabled
   - Verify file permissions
   - Clear browser cookies and cache

3. **API Errors**
   - Check browser console for JavaScript errors
   - Verify all PHP files are accessible
   - Check Apache error logs

### Development Tips

- Use browser developer tools to debug JavaScript
- Check PHP error logs in XAMPP
- Test API endpoints directly with tools like Postman
- Use `var_dump()` or `error_log()` for PHP debugging

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the MIT License.

## Support

For support or questions, please create an issue in the repository or contact the development team.
