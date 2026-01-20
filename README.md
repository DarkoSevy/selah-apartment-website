# Selah Apartment Website - Production System

## Project Overview
A professional, production-ready apartment booking and inquiry website with full content management capabilities.

## Tech Stack
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache/Nginx with PHP support

## Features
### Public-Facing
- Responsive home page with hero section
- Apartment listings with filtering
- Image gallery with lightbox
- Interactive amenities showcase
- Google Maps integration
- Contact forms with validation
- WhatsApp integration
- SEO-optimized pages

### Admin Panel
- Secure authentication system
- Apartment management (CRUD)
- Image upload and management
- Inquiry management dashboard
- Settings configuration
- Activity logging

## Directory Structure
```
selah-apartment-website/
├── public/                    # Document root
│   ├── index.php             # Home page
│   ├── apartments.php        # Apartment listings
│   ├── apartment-detail.php  # Single apartment view
│   ├── amenities.php         # Amenities page
│   ├── gallery.php           # Photo gallery
│   ├── location.php          # Location & map
│   ├── contact.php           # Contact form
│   ├── booking.php           # Booking form
│   ├── privacy.php           # Privacy policy
│   ├── terms.php             # Terms & conditions
│   ├── assets/
│   │   ├── css/
│   │   │   ├── style.css     # Main styles
│   │   │   └── admin.css     # Admin styles
│   │   ├── js/
│   │   │   ├── main.js       # Public JS
│   │   │   └── admin.js      # Admin JS
│   │   └── images/           # Static images
│   └── uploads/              # User-uploaded content
│       ├── apartments/
│       └── gallery/
├── admin/                     # Admin panel
│   ├── index.php             # Dashboard
│   ├── login.php             # Admin login
│   ├── logout.php            # Logout handler
│   ├── apartments.php        # Manage apartments
│   ├── inquiries.php         # View inquiries
│   ├── gallery.php           # Manage gallery
│   └── settings.php          # Site settings
├── includes/                  # Shared PHP files
│   ├── config.php            # Database config
│   ├── db.php                # Database class
│   ├── functions.php         # Utility functions
│   ├── header.php            # Public header
│   ├── footer.php            # Public footer
│   └── admin-header.php      # Admin header
├── api/                       # API endpoints
│   ├── contact.php           # Contact form handler
│   ├── booking.php           # Booking form handler
│   └── upload.php            # File upload handler
├── database/
│   └── schema.sql            # Database structure
└── docs/
    └── DEPLOYMENT.md         # Deployment guide
```

## Installation

### 1. Database Setup
```sql
-- Import the schema
mysql -u username -p database_name < database/schema.sql
```

### 2. Configuration
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'your_database');
```

### 3. File Permissions
```bash
chmod 755 public/uploads
chmod 755 public/uploads/apartments
chmod 755 public/uploads/gallery
```

### 4. Admin Access
Default credentials:
- Username: `admin`
- Password: `ChangeMe123!`

**IMPORTANT**: Change this immediately after first login!

## Security Features
- Password hashing with bcrypt
- CSRF token protection
- SQL injection prevention (prepared statements)
- XSS protection (input sanitization)
- Session security (httponly, secure flags)
- File upload validation
- Rate limiting on forms

## Email Configuration
Edit `includes/config.php` for email notifications:
```php
define('CONTACT_EMAIL', 'info@selahapartment.com');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'your@email.com');
define('SMTP_PASS', 'your_password');
```

## Deployment Checklist
- [ ] Update database credentials
- [ ] Change admin password
- [ ] Configure email settings
- [ ] Set proper file permissions
- [ ] Enable HTTPS/SSL
- [ ] Update WhatsApp number
- [ ] Add Google Maps API key
- [ ] Test all forms
- [ ] Submit sitemap to Google
- [ ] Enable error logging

## Performance Optimization
- Lazy loading images
- CSS/JS minification ready
- Browser caching configured
- Database query optimization
- Image compression recommended

## Browser Support
- Chrome (last 2 versions)
- Firefox (last 2 versions)
- Safari (last 2 versions)
- Edge (last 2 versions)
- Mobile browsers (iOS Safari, Chrome Android)

## Maintenance
- Regular database backups
- Monitor upload directory size
- Review inquiries weekly
- Update content regularly
- Check for security updates

## Support
For technical support or customization:
- Email: support@example.com
- Documentation: See docs/ folder
