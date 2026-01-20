# Selah Apartment Website - Quick Start Guide

## 🚀 Get Started in 5 Minutes

### What You Have
A complete, production-ready apartment booking website with:
- ✅ Modern, responsive design
- ✅ Admin panel for content management
- ✅ Contact and booking forms
- ✅ Image gallery
- ✅ WhatsApp integration
- ✅ SEO-optimized pages
- ✅ Security features built-in

### Immediate Next Steps

#### 1. **Setup Database** (2 minutes)
```bash
# Create database
mysql -u root -p
CREATE DATABASE selah_apartment;
CREATE USER 'selah_user'@'localhost' IDENTIFIED BY 'YourPassword123!';
GRANT ALL ON selah_apartment.* TO 'selah_user'@'localhost';
EXIT;

# Import schema
mysql -u selah_user -p selah_apartment < database/schema.sql
```

#### 2. **Configure Settings** (2 minutes)
Edit `includes/config.php` and update:
```php
// Line 24-27: Database
define('DB_USER', 'selah_user');
define('DB_PASS', 'YourPassword123!');

// Line 30-33: Contact Info
define('SITE_URL', 'https://yourdomain.com');
define('SITE_EMAIL', 'info@yourdomain.com');
define('CONTACT_PHONE', '+250 788 123 456');
define('WHATSAPP_NUMBER', '250788123456');

// Line 14-15: Security (IMPORTANT!)
error_reporting(0);
ini_set('display_errors', 0);
```

#### 3. **Test the Website** (1 minute)
1. Visit: `https://yourdomain.com`
2. Check all pages load
3. Test contact form

#### 4. **Access Admin Panel**
- URL: `https://yourdomain.com/admin/`
- Username: `admin`
- Password: `ChangeMe123!`
- **⚠️ CHANGE THIS PASSWORD IMMEDIATELY!**

## 📋 File Structure Overview

```
selah-apartment-website/
├── public/              # Public website files
│   ├── index.php       # Homepage
│   ├── apartments.php  # Apartment listings
│   ├── contact.php     # Contact form
│   ├── booking.php     # Booking form
│   └── assets/         # CSS, JS, images
├── admin/              # Admin panel
│   ├── login.php       # Admin login
│   └── index.php       # Dashboard
├── includes/           # Backend code
│   ├── config.php      # ⚠️ EDIT THIS FIRST
│   ├── db.php          # Database class
│   └── functions.php   # Utilities
├── api/                # Form handlers
│   ├── contact.php     # Contact form API
│   └── booking.php     # Booking form API
└── database/
    └── schema.sql      # Database structure
```

## ⚙️ Essential Configuration

### Update These Values in `config.php`:

| Setting | Line | Example |
|---------|------|---------|
| Database User | 25 | `'selah_user'` |
| Database Password | 26 | `'YourSecurePassword'` |
| Site URL | 30 | `'https://selahapartment.com'` |
| Contact Email | 31 | `'info@selahapartment.com'` |
| Phone Number | 32 | `'+250 788 123 456'` |
| WhatsApp Number | 33 | `'250788123456'` (no spaces/+) |

### For Production:
```php
// Line 13-15
error_reporting(0);
ini_set('display_errors', 0);
ini_set('session.cookie_secure', 1); // Requires HTTPS
```

## 🔐 Security Checklist

- [ ] Change admin password immediately
- [ ] Update database credentials
- [ ] Set display_errors to 0
- [ ] Enable HTTPS/SSL
- [ ] Set proper file permissions (755 for dirs, 644 for files)
- [ ] Make uploads directory writable (755)

## 📧 Email Setup

### Option 1: PHP mail() (Default)
Works on most shared hosting - no setup needed.

### Option 2: SMTP (Gmail)
Edit `config.php` lines 46-51:
```php
define('SMTP_ENABLED', true);
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'youremail@gmail.com');
define('SMTP_PASS', 'your-app-password'); // Use app-specific password
```

## 🎨 Customize Appearance

### Change Colors
Edit `public/assets/css/style.css` lines 7-14:
```css
:root {
    --primary-color: #2c3e50;    /* Main color */
    --secondary-color: #3498db;  /* Accent color */
    --accent-color: #e74c3c;     /* Highlights */
}
```

### Update Logo
Replace text in `includes/header.php` line 54 or add image:
```php
<a href="/" class="logo">
    <img src="/assets/images/logo.png" alt="Selah Apartment">
</a>
```

## 📱 Add Social Media

Update `config.php` lines 64-66:
```php
define('FACEBOOK_URL', 'https://facebook.com/yourpage');
define('INSTAGRAM_URL', 'https://instagram.com/yourpage');
define('TWITTER_URL', 'https://twitter.com/yourpage');
```

## 🗺️ Google Maps Setup

1. Get API key: https://console.cloud.google.com
2. Enable Maps JavaScript API
3. Add to `config.php` line 62:
```php
define('GOOGLE_MAPS_API_KEY', 'YOUR_API_KEY_HERE');
```

## 📊 Add Google Analytics

Add to `config.php` line 63:
```php
define('GOOGLE_ANALYTICS_ID', 'G-XXXXXXXXXX');
```

## 🖼️ Upload Images

### Via Admin Panel:
1. Login to `/admin/`
2. Go to "Apartments" or "Gallery"
3. Upload images (max 5MB each)

### Via FTP:
Upload to:
- `public/uploads/apartments/` - For apartment photos
- `public/uploads/gallery/` - For gallery images

## ✅ Testing Checklist

After setup, test:
- [ ] Homepage loads
- [ ] All navigation links work
- [ ] Apartments page displays
- [ ] Contact form sends email
- [ ] Admin login works
- [ ] WhatsApp button opens chat
- [ ] Phone links work on mobile
- [ ] Site is responsive on mobile

## 🆘 Quick Troubleshooting

### "Database connection error"
➜ Check username/password in `config.php`
➜ Verify MySQL service is running
➜ Check database exists

### "Permission denied" errors
➜ Set folders to 755: `chmod 755 directory/`
➜ Set files to 644: `chmod 644 file.php`
➜ Make uploads writable: `chmod 755 public/uploads`

### Forms not working
➜ Check email settings in `config.php`
➜ Verify CSRF token is enabled
➜ Check server error logs

### Can't login to admin
Reset password in MySQL:
```sql
UPDATE admin_users 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE username = 'admin';
```
Password becomes: `ChangeMe123!`

## 📚 Full Documentation

- **Complete Deployment Guide**: `docs/DEPLOYMENT.md`
- **README**: `README.md`
- **Database Schema**: `database/schema.sql`

## 🎯 Next Steps After Setup

1. **Add Your Apartments**
   - Login to admin panel
   - Add apartment details
   - Upload quality photos (3-5 per apartment)

2. **Customize Content**
   - Update homepage text
   - Add amenities
   - Upload gallery images
   - Write privacy policy

3. **Go Live**
   - Point domain to server
   - Enable SSL certificate
   - Submit to Google Search Console
   - Announce on social media

## 💡 Pro Tips

- Use high-quality images (1920x1080px)
- Keep apartment descriptions concise
- Respond to inquiries within 24 hours
- Update content regularly
- Enable automatic backups
- Monitor form submissions daily

## 📞 Support

- Check `docs/DEPLOYMENT.md` for detailed instructions
- Review code comments for functionality
- Log files located in `/logs/` directory

---

**Remember**: This is a commercial-grade system. Treat it professionally and maintain it regularly for best results!
