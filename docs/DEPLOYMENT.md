# Selah Apartment Website - Deployment Guide

## Pre-Deployment Checklist

### 1. Server Requirements
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PHP**: 7.4 or higher (8.0+ recommended)
- **MySQL**: 5.7 or higher (8.0+ recommended)
- **PHP Extensions Required**:
  - pdo_mysql
  - mysqli
  - gd (for image processing)
  - mbstring
  - fileinfo
  - openssl
  - curl

### 2. Domain & Hosting Setup
- Purchase domain name (e.g., selahapartment.com)
- Set up SSL certificate (free with Let's Encrypt)
- Point DNS to your server

## Step-by-Step Deployment

### Step 1: Upload Files
1. Upload all files to your server's document root (usually `/public_html` or `/var/www/html`)
2. The `/public` folder should be your document root
3. Ensure `/includes`, `/api`, `/admin`, `/database` are NOT publicly accessible

### Step 2: Set File Permissions
```bash
# Set correct ownership (replace 'username' with your user)
chown -R username:username /path/to/selah-apartment-website

# Set directory permissions
find /path/to/selah-apartment-website -type d -exec chmod 755 {} \;

# Set file permissions
find /path/to/selah-apartment-website -type f -exec chmod 644 {} \;

# Set upload directories to writable
chmod 755 /path/to/selah-apartment-website/public/uploads
chmod 755 /path/to/selah-apartment-website/public/uploads/apartments
chmod 755 /path/to/selah-apartment-website/public/uploads/gallery
chmod 755 /path/to/selah-apartment-website/logs
```

### Step 3: Create MySQL Database
```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE selah_apartment CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Create database user
CREATE USER 'selah_user'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD_HERE';

# Grant privileges
GRANT ALL PRIVILEGES ON selah_apartment.* TO 'selah_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Step 4: Import Database Schema
```bash
mysql -u selah_user -p selah_apartment < /path/to/database/schema.sql
```

### Step 5: Configure the Application

#### Edit `/includes/config.php`:
```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'selah_user');           // Your database username
define('DB_PASS', 'YOUR_DATABASE_PASSWORD'); // Your database password
define('DB_NAME', 'selah_apartment');

// Site Configuration
define('SITE_URL', 'https://www.selahapartment.com'); // Your actual domain
define('SITE_EMAIL', 'info@selahapartment.com');      // Your contact email
define('CONTACT_PHONE', '+250 788 123 456');          // Your phone number
define('WHATSAPP_NUMBER', '250788123456');            // WhatsApp (no + or spaces)

// Production Settings
error_reporting(0);                    // Disable error display
ini_set('display_errors', 0);         // Disable error display
ini_set('session.cookie_secure', 1);  // Enable for HTTPS only

// Email Configuration (if using SMTP)
define('SMTP_ENABLED', true);
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-specific-password');

// Google Maps API Key
define('GOOGLE_MAPS_API_KEY', 'YOUR_API_KEY_HERE');

// Social Media URLs
define('FACEBOOK_URL', 'https://facebook.com/yourpage');
define('INSTAGRAM_URL', 'https://instagram.com/yourpage');
define('TWITTER_URL', 'https://twitter.com/yourpage');
```

### Step 6: Secure the Admin Panel

#### Change Default Admin Password:
1. Login to admin panel: `https://your domain.com/admin/`
2. Username: `admin`
3. Password: `ChangeMe123!`
4. **IMMEDIATELY** go to Settings and change your password!

#### Update Admin Email:
```sql
UPDATE admin_users SET email = 'youremail@example.com' WHERE username = 'admin';
```

### Step 7: Configure Apache (if using Apache)

Create or edit `.htaccess` in the `/public` folder:
```apache
# Security Headers
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>

# Redirect www to non-www (optional)
RewriteEngine On
RewriteCond %{HTTP_HOST} ^www\.(.*)$ [NC]
RewriteRule ^(.*)$ https://%1/$1 [R=301,L]

# Force HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Pretty URLs
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^([^/]+)$ $1.php [L,QSA]

# Protect sensitive files
<FilesMatch "(config\.php|db\.php|functions\.php)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Disable directory browsing
Options -Indexes

# Enable gzip compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json
</IfModule>

# Browser Caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

### Step 8: SSL Certificate Setup (Let's Encrypt)
```bash
# Install Certbot
sudo apt update
sudo apt install certbot python3-certbot-apache

# Get certificate
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com

# Auto-renewal (should be automatic, but verify)
sudo certbot renew --dry-run
```

### Step 9: Upload Sample Images
1. Prepare apartment images (at least 3 per apartment)
2. Upload via admin panel or FTP to:
   - `/public/uploads/apartments/`
   - `/public/uploads/gallery/`
3. Update database image paths if needed

### Step 10: Configure Google Maps
1. Get Google Maps API Key from [Google Cloud Console](https://console.cloud.google.com)
2. Enable Maps JavaScript API and Maps Embed API
3. Add to `config.php`
4. Add your location's embed code in admin settings

## Post-Deployment Tasks

### Security Hardening
1. **Change all default passwords**
2. **Review file permissions**
3. **Enable firewall** (UFW on Ubuntu):
   ```bash
   sudo ufw allow 80/tcp
   sudo ufw allow 443/tcp
   sudo ufw allow 22/tcp
   sudo ufw enable
   ```
4. **Install fail2ban**:
   ```bash
   sudo apt install fail2ban
   ```
5. **Regular backups** (database + files):
   ```bash
   # Database backup
   mysqldump -u selah_user -p selah_apartment > backup_$(date +%Y%m%d).sql
   
   # Files backup
   tar -czf files_backup_$(date +%Y%m%d).tar.gz /path/to/selah-apartment-website
   ```

### Performance Optimization
1. **Enable OPcache** in `php.ini`:
   ```ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.max_accelerated_files=10000
   ```
2. **Optimize images** before uploading (use TinyPNG or similar)
3. **Enable CDN** (optional, e.g., Cloudflare)
4. **Database optimization**:
   ```sql
   OPTIMIZE TABLE apartments;
   OPTIMIZE TABLE inquiries;
   OPTIMIZE TABLE bookings;
   ```

### SEO Setup
1. **Submit sitemap to Google Search Console**
2. **Create and submit sitemap.xml**:
   ```xml
   <?xml version="1.0" encoding="UTF-8"?>
   <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
       <url><loc>https://yourdomain.com/</loc><priority>1.0</priority></url>
       <url><loc>https://yourdomain.com/apartments.php</loc><priority>0.9</priority></url>
       <url><loc>https://yourdomain.com/amenities.php</loc><priority>0.8</priority></url>
       <url><loc>https://yourdomain.com/gallery.php</loc><priority>0.8</priority></url>
       <url><loc>https://yourdomain.com/location.php</loc><priority>0.8</priority></url>
       <url><loc>https://yourdomain.com/contact.php</loc><priority>0.9</priority></url>
   </urlset>
   ```
3. **Add Google Analytics** tracking code in `config.php`
4. **Optimize meta descriptions** for each page

### Testing Checklist
- [ ] All pages load correctly
- [ ] Forms submit successfully
- [ ] Email notifications working
- [ ] Admin panel accessible and functional
- [ ] Images display correctly
- [ ] Mobile responsive on all devices
- [ ] SSL certificate working (https://)
- [ ] WhatsApp button works
- [ ] Google Maps displays correctly
- [ ] Contact form sends emails
- [ ] Booking form works
- [ ] Payment methods configured (if applicable)

### Monitoring & Maintenance
1. **Setup monitoring**:
   - Uptime monitoring (UptimeRobot, Pingdom)
   - Error logging review weekly
   - Database size monitoring
2. **Regular tasks**:
   - Weekly database backup
   - Monthly security updates
   - Quarterly content review
   - Review and respond to inquiries daily

## Troubleshooting

### Common Issues

**Issue: Database connection error**
- Check credentials in config.php
- Verify MySQL service is running
- Check database user permissions

**Issue: Images not displaying**
- Check file permissions on uploads folder
- Verify image paths in database
- Check if GD extension is installed

**Issue: Forms not submitting**
- Check CSRF token configuration
- Verify email settings
- Check server error logs

**Issue: Admin can't login**
- Reset password directly in database:
  ```sql
  UPDATE admin_users 
  SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
  WHERE username = 'admin';
  -- Password will be: ChangeMe123!
  ```

## Support Contacts
For technical support with this system:
- Documentation: Check README.md
- Logs location: `/logs/`
- Database backup: Setup automated daily backups

## Update Log
Keep track of major changes and updates:
- v1.0 - Initial deployment (Date)
- v1.1 - Added feature X (Date)
