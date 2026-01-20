# Tenant Portal Quick Reference Guide

## 🎯 Quick Start

### Starting the Server
```bash
cd d:/pro-J_ct/selah-apartment-website
php -S localhost:8000 -t public
```

### Access URLs
- **Login Page:** http://localhost:8000/portal-login.php
- **Tenant Dashboard:** http://localhost:8000/tenant/dashboard.php

## 🔑 Demo Credentials

### Tenant Account 1 (Has Overdue Balance)
- **Email:** john.doe@email.com
- **Password:** demo123
- **Unit:** 101
- **Balance:** -400,000 RWF (Overdue)

### Tenant Account 2 (Up to Date)
- **Email:** jane.smith@email.com
- **Password:** demo456
- **Unit:** 203
- **Balance:** 0 RWF (Current)

### Admin Account
- **Email:** admin@selahapartment.com
- **Password:** admin123

## 📋 New Features Implemented

### 1. Document Downloads 📄
- **Location:** Navigation → Documents
- **Features:**
  - View all lease agreements and payment receipts
  - Download documents as PDF
  - See file size and upload date
  - Secure access (only your documents)

### 2. Payment Reminders 💰
- **Location:** Dashboard (automatic)
- **Features:**
  - Yellow alert: Payment due within 7 days
  - Red alert: Overdue payment
  - Shows amount due and days remaining
  - Automatically hidden when not applicable

### 3. Profile Editing 👤
- **Location:** Navigation → Profile
- **Features:**
  - Update contact information (name, email, phone)
  - Change password (requires current password)
  - View lease details (read-only)
  - Success/error feedback messages

## 🗺️ Navigation Map

```
Portal Login
    │
    ├─→ Tenant Dashboard (Main Hub)
    │       ├─→ Recent Payments
    │       ├─→ Recent Announcements
    │       ├─→ Payment Reminder (conditional)
    │       └─→ Quick Actions
    │
    ├─→ Payments
    │       └─→ Full payment history
    │
    ├─→ Messages (Communications)
    │       └─→ Announcements from management
    │
    ├─→ Maintenance
    │       └─→ Submit/track maintenance requests
    │
    ├─→ Documents ⭐ NEW
    │       └─→ Download lease agreements & receipts
    │
    ├─→ Profile ⭐ NEW
    │       ├─→ Update contact info
    │       └─→ Change password
    │
    └─→ Logout
```

## 🔧 Technical Details

### File Locations
- **Documents Page:** `public/tenant/documents.php`
- **Download Handler:** `public/tenant/download.php`
- **Profile Page:** `public/tenant/profile.php`
- **Dashboard (Enhanced):** `public/tenant/dashboard.php`
- **Database Mock:** `includes/db-mock.php`
- **Authentication:** `includes/auth.php`

### Database Tables
- `tenants` - Tenant information
- `documents` - Lease agreements and receipts
- `payments` - Payment history
- `communications` - Announcements
- `maintenance_requests` - Service requests

## 🧪 Testing Checklist

- [ ] Login with tenant credentials
- [ ] View payment reminder on dashboard
- [ ] Navigate to Documents page
- [ ] Download a document
- [ ] Update profile information
- [ ] Change password
- [ ] Logout and login with new password
- [ ] Check all navigation links
- [ ] Verify session timeout (1 hour)

## 🎨 UI Components

### Color Scheme
- **Primary:** #667eea (Purple)
- **Gradient:** #667eea → #764ba2
- **Success:** #27ae60 (Green)
- **Warning:** #ffc107 (Yellow)
- **Danger:** #e74c3c (Red)
- **Background:** #f5f7fa (Light Gray)

### Icons
- Dashboard: fas fa-th
- Payments: fas fa-receipt
- Messages: fas fa-bullhorn
- Maintenance: fas fa-tools
- Documents: fas fa-file-alt
- Profile: fas fa-user-cog

## 🔒 Security Features

- ✅ Session-based authentication
- ✅ Password hashing (bcrypt)
- ✅ Document ownership verification
- ✅ XSS protection (htmlspecialchars)
- ✅ Session timeout (1 hour)
- ✅ Secure password change flow
- ✅ Input validation

## 📞 Support

For issues or questions:
1. Check the main README.md
2. Review PROJECT_SUMMARY.md
3. See QUICKSTART.md for setup help
4. Check walkthrough.md in artifacts folder

---

**Status:** ✅ All Features Implemented and Ready for Testing  
**Version:** 1.0  
**Last Updated:** January 20, 2026
