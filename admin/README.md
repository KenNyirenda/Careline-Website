# Careline CMS - Admin Panel

A user-friendly content management system for the Careline website.

## Features

- **Secure Login System**: Password-protected admin access
- **Page Management**: Edit content for Home, About, and Contact pages
- **Section-Based Editing**: Collapsible sections for easy navigation
- **Image Upload**: Upload and manage images for different sections
- **Dynamic Cards**: Add, remove, and edit cards for testimonials, services, and values
- **Live Preview**: Preview changes before publishing
- **Responsive Design**: Clean, modern interface using Tailwind CSS

## Installation

1. **Database Setup**: The system will automatically create the database and tables on first run.

2. **Default Login Credentials**:
   - Username: `admin`
   - Password: `admin123`

   **Important**: Change the default password after first login!

3. **File Permissions**: Ensure the `uploads/` directory is writable:
   ```bash
   chmod 755 admin/uploads
   ```

## Directory Structure

```
admin/
├── config/
│   ├── config.php          # Main configuration
│   └── database.php        # Database connection and initialization
├── includes/
│   ├── functions.php       # Content management functions
│   ├── header.php         # Admin panel header
│   ├── sidebar.php        # Navigation sidebar
│   └── footer.php         # Admin panel footer
├── pages/
│   ├── home.php           # Home page editor
│   ├── about.php          # About page editor
│   └── contact.php        # Contact page editor
├── api/
│   ├── upload.php         # Image upload endpoint
│   └── cards.php          # Card management endpoint
├── assets/
│   └── admin.js           # Admin panel JavaScript
├── uploads/               # Uploaded images directory
├── index.php              # Main admin panel
├── login.php              # Login page
└── logout.php             # Logout handler
```

## Usage

### Accessing the Admin Panel

1. Navigate to: `http://localhost/Careline%20Website/Careline-Website/admin/`
2. Login with default credentials
3. Select a page from the sidebar
4. Edit content in the collapsible sections
5. Click "Save Changes" to save
6. Click "Preview" to view changes on the live site

### Editing Content

1. **Text Content**: Simply edit the text fields and click "Save Changes"
2. **Images**: Click "Upload Image" button, select an image, and it will be uploaded and the path will be filled automatically
3. **Cards**: Click "+ Add Card" to add new cards, or "Remove" to delete existing ones

### Adding New Sections

To add a new section to a page:

1. Open the corresponding page editor (e.g., `pages/home.php`)
2. Add a new section div following the existing pattern
3. Create a form with appropriate fields
4. The section will automatically be saved to the database

## Database Schema

### Tables

- **pages**: Stores page information
- **content_sections**: Stores section content as JSON
- **cards**: Stores dynamic card data
- **admin_users**: Stores admin user credentials

## Security Notes

- All passwords are hashed using PHP's `password_hash()`
- Input is sanitized using `sanitizeInput()` function
- Session-based authentication
- SQL injection protection using prepared statements

## Customization

### Adding New Pages

1. Add page name to `$pages` array in `includes/sidebar.php`
2. Create a new editor file in `pages/` directory
3. Follow the pattern of existing page editors

### Styling

The admin panel uses Tailwind CSS via CDN. To customize:
- Modify classes in the PHP files
- Or include a custom CSS file in `includes/header.php`

## Support

For issues or questions, please contact the development team.

