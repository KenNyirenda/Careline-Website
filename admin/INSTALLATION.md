# Installation Guide - Careline CMS Admin Panel

## Quick Start

1. **Access the Admin Panel**
   - Navigate to: `http://localhost/Careline%20Website/Careline-Website/admin/`
   - Or: `http://localhost/Careline Website/Careline-Website/admin/`

2. **First Time Setup**
   - The database will be automatically created on first access
   - Default login credentials:
     - **Username**: `admin`
     - **Password**: `admin123`

3. **Change Default Password**
   - After logging in, you should change the default password
   - This can be done by editing the database directly or adding a password change feature

## Database Configuration

Edit `admin/config/database.php` if your MySQL credentials are different:

```php
define('DB_HOST', 'localhost');  // Your database host
define('DB_USER', 'root');       // Your database username
define('DB_PASS', '');           // Your database password
define('DB_NAME', 'careline_cms'); // Database name (will be created automatically)
```

## File Permissions

Ensure the uploads directory is writable:

**Windows (XAMPP)**: Usually no action needed, but if you encounter upload issues:
- Right-click `admin/uploads` folder
- Properties → Security → Edit permissions

**Linux/Mac**:
```bash
chmod 755 admin/uploads
```

## Troubleshooting

### Database Connection Error
- Check MySQL is running in XAMPP
- Verify database credentials in `config/database.php`
- Ensure MySQL service is started

### Image Upload Not Working
- Check `admin/uploads` directory exists and is writable
- Verify file permissions
- Check PHP `upload_max_filesize` in php.ini

### Login Not Working
- Clear browser cookies/session
- Check PHP sessions are enabled
- Verify database was created successfully

### Pages Not Loading
- Check file paths are correct
- Verify all files are in the correct directories
- Check PHP error logs in XAMPP

## Next Steps

1. **Customize Content**: Start editing your pages through the admin panel
2. **Add More Pages**: Follow the pattern in `admin/pages/` to add new page editors
3. **Customize Styling**: Modify Tailwind classes or add custom CSS
4. **Add Features**: Extend functionality by adding new API endpoints

## Security Recommendations

1. **Change Default Password**: Immediately after installation
2. **Use Strong Passwords**: For production environments
3. **Restrict Access**: Use .htaccess or server-level restrictions
4. **Regular Backups**: Backup your database regularly
5. **Keep Updated**: Update PHP and MySQL regularly

## Support

For issues or questions, refer to the main README.md file or contact the development team.

