# Selah Apartment Website - Test Scenarios

## Document Information
- **Version:** 1.0
- **Last Updated:** January 20, 2026
- **Purpose:** Comprehensive test scenarios for all system features

---

## Table of Contents
1. [Testing Environment Setup](#testing-environment-setup)
2. [Tenant Portal Test Scenarios](#tenant-portal-test-scenarios)
3. [Admin Panel Test Scenarios](#admin-panel-test-scenarios)
4. [Public Website Test Scenarios](#public-website-test-scenarios)
5. [Integration Test Scenarios](#integration-test-scenarios)
6. [Security Test Scenarios](#security-test-scenarios)
7. [Performance Test Scenarios](#performance-test-scenarios)
8. [Browser Compatibility Testing](#browser-compatibility-testing)
9. [Mobile Responsiveness Testing](#mobile-responsiveness-testing)

---

## Testing Environment Setup

### Prerequisites
```bash
# Start the PHP development server
cd d:/pro-J_ct/selah-apartment-website
php -S localhost:8000 -t public
```

### Test Accounts

#### Tenant Accounts
| Email | Password | Unit | Balance | Purpose |
|-------|----------|------|---------|---------|
| john.doe@email.com | demo123 | 101 | -400,000 RWF | Test overdue payments |
| jane.smith@email.com | demo456 | 203 | 0 RWF | Test current account |

#### Admin Account
| Email | Password | Purpose |
|-------|----------|---------|
| admin@selahapartment.com | admin123 | Full admin access |

### URLs
- **Public Homepage:** http://localhost:8000/
- **Tenant Login:** http://localhost:8000/portal-login.php
- **Admin Login:** http://localhost:8000/admin/login.php

---

## Tenant Portal Test Scenarios

### TP-001: Tenant Login Flow
**Priority:** Critical  
**Category:** Authentication

#### Test Case 1: Successful Login
- **Steps:**
  1. Navigate to http://localhost:8000/portal-login.php
  2. Enter email: `john.doe@email.com`
  3. Enter password: `demo123`
  4. Click "Login" button
- **Expected Result:**
  - Redirect to tenant dashboard
  - Display welcome message with tenant name
  - Show navigation menu with all portal options
- **Verification:** User is on `/tenant/dashboard.php` and sees personalized content

#### Test Case 2: Invalid Credentials
- **Steps:**
  1. Navigate to tenant login page
  2. Enter email: `invalid@email.com`
  3. Enter password: `wrongpass`
  4. Click "Login"
- **Expected Result:**
  - Error message displayed: "Invalid credentials"
  - User remains on login page
  - Login form is cleared
- **Verification:** Session is not created, no redirect occurs

#### Test Case 3: Empty Fields Validation
- **Steps:**
  1. Navigate to tenant login page
  2. Click "Login" without entering credentials
- **Expected Result:**
  - Browser validation shows "Please fill out this field"
  - Form does not submit
- **Verification:** HTML5 required attribute prevents submission

---

### TP-002: Dashboard Features
**Priority:** High  
**Category:** UI/UX

#### Test Case 1: Payment Reminder - Overdue
- **Steps:**
  1. Login as `john.doe@email.com` (has overdue balance)
  2. View dashboard
- **Expected Result:**
  - Red alert box displayed at top
  - Shows overdue amount: "400,000 RWF"
  - Message indicates payment is overdue
  - "Make Payment" button is visible
- **Verification:** Alert uses red/danger styling

#### Test Case 2: Payment Reminder - Upcoming
- **Steps:**
  1. Modify mock data to set due date 5 days in future
  2. Login as tenant
  3. View dashboard
- **Expected Result:**
  - Yellow/warning alert displayed
  - Shows amount and days remaining
  - "Make Payment" button visible
- **Verification:** Alert uses yellow/warning styling

#### Test Case 3: No Payment Reminder
- **Steps:**
  1. Login as `jane.smith@email.com` (balance: 0)
  2. View dashboard
- **Expected Result:**
  - No payment reminder alert shown
  - Dashboard shows standard content only
- **Verification:** Alert div is not rendered

#### Test Case 4: Recent Payments Display
- **Steps:**
  1. Login as tenant with payment history
  2. View dashboard
- **Expected Result:**
  - "Recent Payments" section shows last 3 payments
  - Each payment shows: date, amount, status
  - Amounts formatted as RWF currency
- **Verification:** Payments sorted by date (newest first)

---

### TP-003: Payment History
**Priority:** High  
**Category:** Data Display

#### Test Case 1: View Full Payment History
- **Steps:**
  1. Login as tenant
  2. Click "Payments" in navigation
  3. View payments page
- **Expected Result:**
  - Table displays all payments
  - Columns: Date, Amount, Status, Method, Reference
  - Payments sorted newest to oldest
  - Status badges color-coded (green=paid, yellow=pending, red=failed)
- **Verification:** All historical payments visible

#### Test Case 2: Empty Payment History
- **Steps:**
  1. Login as new tenant with no payments
  2. Navigate to Payments
- **Expected Result:**
  - Message: "No payment history found"
  - Empty state with helpful text
- **Verification:** No errors, graceful empty state

---

### TP-004: Document Downloads
**Priority:** High  
**Category:** File Management

#### Test Case 1: View Documents List
- **Steps:**
  1. Login as tenant
  2. Click "Documents" in navigation
- **Expected Result:**
  - List of documents displayed
  - Each shows: title, type (Lease/Receipt), upload date, file size
  - Download button for each document
- **Verification:** Only tenant's own documents visible

#### Test Case 2: Download Document
- **Steps:**
  1. On documents page
  2. Click download button for a lease agreement
- **Expected Result:**
  - File downloads to browser
  - Filename format: `lease_agreement_unit101.pdf`
  - PDF opens successfully
- **Verification:** File size matches displayed size

#### Test Case 3: Document Security
- **Steps:**
  1. Login as Tenant A
  2. Note document ID from URL
  3. Logout and login as Tenant B
  4. Try to access Tenant A's document by direct URL manipulation
- **Expected Result:**
  - Access denied error
  - Redirect to documents page or show 403 error
- **Verification:** Document ownership is verified server-side

#### Test Case 4: No Documents Available
- **Steps:**
  1. Login as tenant with no documents
  2. Navigate to Documents
- **Expected Result:**
  - Empty state message displayed
  - No download buttons shown
- **Verification:** Graceful handling of empty state

---

### TP-005: Profile Management
**Priority:** High  
**Category:** User Management

#### Test Case 1: View Profile Information
- **Steps:**
  1. Login as tenant
  2. Click "Profile" in navigation
- **Expected Result:**
  - Form displays current: name, email, phone
  - Lease details shown (read-only): unit, lease start/end, monthly rent
  - Password change section visible
- **Verification:** All fields populated with correct data

#### Test Case 2: Update Contact Information
- **Steps:**
  1. On profile page
  2. Change phone number to new value
  3. Click "Update Profile"
- **Expected Result:**
  - Success message: "Profile updated successfully"
  - New phone number saved
  - Page shows updated information
- **Verification:** Data persists after page refresh

#### Test Case 3: Change Password - Success
- **Steps:**
  1. On profile page, scroll to password section
  2. Enter current password: `demo123`
  3. Enter new password: `newpass456`
  4. Confirm new password: `newpass456`
  5. Click "Change Password"
- **Expected Result:**
  - Success message displayed
  - Password updated in system
- **Verification:** 
  - Logout and login with new password successfully
  - Old password no longer works

#### Test Case 4: Change Password - Incorrect Current
- **Steps:**
  1. Enter incorrect current password
  2. Enter new password and confirmation
  3. Click "Change Password"
- **Expected Result:**
  - Error message: "Current password is incorrect"
  - Password not changed
- **Verification:** Can still login with original password

#### Test Case 5: Change Password - Mismatch
- **Steps:**
  1. Enter correct current password
  2. Enter new password: `newpass456`
  3. Enter confirmation: `different123`
  4. Click "Change Password"
- **Expected Result:**
  - Error message: "New passwords do not match"
  - Password not changed
- **Verification:** Client-side or server-side validation prevents update

---

### TP-006: Maintenance Requests
**Priority:** High  
**Category:** Service Requests

#### Test Case 1: Submit Maintenance Request
- **Steps:**
  1. Login as tenant
  2. Navigate to Maintenance
  3. Click "Submit New Request"
  4. Fill form:
     - Category: "Plumbing"
     - Priority: "High"
     - Description: "Leaking faucet in kitchen"
  5. Submit request
- **Expected Result:**
  - Success message displayed
  - Request appears in "My Requests" list
  - Status shows as "Pending"
  - Request ID generated
- **Verification:** Request timestamp is current

#### Test Case 2: View Request Status
- **Steps:**
  1. Navigate to Maintenance
  2. View submitted requests list
- **Expected Result:**
  - All tenant's requests listed
  - Each shows: ID, category, priority, status, date
  - Status badges color-coded
  - Can click to view details
- **Verification:** Requests sorted by date (newest first)

#### Test Case 3: Track Request Progress
- **Steps:**
  1. View specific maintenance request
- **Expected Result:**
  - Shows full details: description, photos (if any), status history
  - Admin responses/notes visible
  - Timestamp for status changes
- **Verification:** Timeline shows complete history

---

### TP-007: Communications/Announcements
**Priority:** Medium  
**Category:** Information Display

#### Test Case 1: View Announcements
- **Steps:**
  1. Login as tenant
  2. Click "Messages" in navigation
- **Expected Result:**
  - List of announcements from management
  - Each shows: title, date, category, message
  - Sorted newest to oldest
  - Categories color-coded (info, warning, urgent)
- **Verification:** All active announcements visible

#### Test Case 2: Dashboard Preview
- **Steps:**
  1. View dashboard
  2. Check announcements section
- **Expected Result:**
  - Shows 3 most recent announcements
  - Link to "View All Messages"
- **Verification:** Preview matches full messages page

---

### TP-008: Session Management
**Priority:** Critical  
**Category:** Security

#### Test Case 1: Session Timeout
- **Steps:**
  1. Login as tenant
  2. Wait idle for 1 hour (or adjust session timeout in config)
  3. Try to navigate to any portal page
- **Expected Result:**
  - Redirect to login page
  - Message: "Session expired, please login again"
- **Verification:** Session destroyed server-side

#### Test Case 2: Logout Functionality
- **Steps:**
  1. Login as tenant
  2. Click "Logout" button
- **Expected Result:**
  - Redirect to login page
  - Success message: "Logged out successfully"
  - Cannot access portal pages without re-login
- **Verification:** Session completely cleared

#### Test Case 3: Concurrent Sessions
- **Steps:**
  1. Login as tenant in Browser A
  2. Login as same tenant in Browser B
  3. Perform actions in both browsers
- **Expected Result:**
  - Both sessions work independently OR
  - Second login invalidates first session (based on security policy)
- **Verification:** Document expected behavior

---

## Admin Panel Test Scenarios

### AP-001: Admin Login
**Priority:** Critical  
**Category:** Authentication

#### Test Case 1: Successful Admin Login
- **Steps:**
  1. Navigate to http://localhost:8000/admin/login.php
  2. Enter email: `admin@selahapartment.com`
  3. Enter password: `admin123`
  4. Click "Login"
- **Expected Result:**
  - Redirect to admin dashboard
  - Show admin name in header
  - Display full navigation menu
- **Verification:** Admin session created with elevated privileges

#### Test Case 2: Invalid Admin Credentials
- **Steps:**
  1. Try to login with wrong credentials
- **Expected Result:**
  - Error message displayed
  - No session created
  - Remains on login page
- **Verification:** No access to admin panel

---

### AP-002: Tenant Management
**Priority:** High  
**Category:** CRUD Operations

#### Test Case 1: View All Tenants
- **Steps:**
  1. Login as admin
  2. Navigate to "Tenants" section
- **Expected Result:**
  - Table shows all tenants
  - Columns: Name, Email, Unit, Phone, Lease End, Balance, Actions
  - Search/filter functionality available
- **Verification:** All tenant records displayed

#### Test Case 2: Add New Tenant
- **Steps:**
  1. On tenants page, click "Add Tenant"
  2. Fill form with new tenant details:
     - Name: "Test Tenant"
     - Email: "test@email.com"
     - Unit: "305"
     - Phone: "+250788123456"
     - Lease dates and rent amount
  3. Click "Save"
- **Expected Result:**
  - Success message displayed
  - New tenant appears in list
  - Email sent to tenant with login credentials
- **Verification:** Tenant can login immediately

#### Test Case 3: Edit Tenant Information
- **Steps:**
  1. Click "Edit" button for existing tenant
  2. Modify phone number
  3. Save changes
- **Expected Result:**
  - Success message
  - Changes reflected in tenant list
  - Tenant sees updated info in their profile
- **Verification:** Data persists in database

#### Test Case 4: Delete Tenant
- **Steps:**
  1. Click "Delete" for a tenant
  2. Confirm deletion in popup
- **Expected Result:**
  - Confirmation dialog appears
  - After confirmation, tenant removed from list
  - Success message displayed
- **Verification:** Tenant cannot login anymore

#### Test Case 5: Search Tenants
- **Steps:**
  1. Use search box to filter by name or unit
- **Expected Result:**
  - Results update in real-time
  - Shows only matching tenants
- **Verification:** Search is case-insensitive

---

### AP-003: Payment Management
**Priority:** High  
**Category:** Financial

#### Test Case 1: View All Payments
- **Steps:**
  1. Navigate to "Payments" section
- **Expected Result:**
  - Table shows all payments across all tenants
  - Columns: Date, Tenant, Unit, Amount, Status, Method
  - Filter by status/date range
  - Sort functionality
- **Verification:** Payment totals calculated correctly

#### Test Case 2: Record New Payment
- **Steps:**
  1. Click "Add Payment"
  2. Select tenant from dropdown
  3. Enter amount, date, method
  4. Click "Save"
- **Expected Result:**
  - Payment recorded successfully
  - Tenant balance updated
  - Payment appears in tenant's history
  - Receipt generated
- **Verification:** Balance calculations correct

#### Test Case 3: Filter by Status
- **Steps:**
  1. Filter payments to show only "Pending"
- **Expected Result:**
  - Only pending payments displayed
  - Count shown in filter badge
- **Verification:** Filter applies correctly

#### Test Case 4: Export Payments Report
- **Steps:**
  1. Select date range
  2. Click "Export" button
- **Expected Result:**
  - CSV/Excel file downloads
  - Contains all payments in range
  - Properly formatted
- **Verification:** File opens in Excel/Sheets

---

### AP-004: Maintenance Request Management
**Priority:** High  
**Category:** Service Management

#### Test Case 1: View All Requests
- **Steps:**
  1. Navigate to "Maintenance" section
- **Expected Result:**
  - Shows all requests from all tenants
  - Filter by status, priority, category
  - Sort by date, priority
- **Verification:** All requests visible

#### Test Case 2: Update Request Status
- **Steps:**
  1. Click on a "Pending" request
  2. Change status to "In Progress"
  3. Add admin note
  4. Save
- **Expected Result:**
  - Status updated successfully
  - Tenant sees new status in their portal
  - Admin note logged with timestamp
- **Verification:** Status change notifies tenant (if notifications enabled)

#### Test Case 3: Complete Maintenance Request
- **Steps:**
  1. Select "In Progress" request
  2. Change status to "Completed"
  3. Add completion notes
  4. Save
- **Expected Result:**
  - Status changed to completed
  - Completion timestamp recorded
  - Request moves to "Completed" filter
- **Verification:** Tenant sees completed status

#### Test Case 4: Priority Filtering
- **Steps:**
  1. Filter by "High Priority" only
- **Expected Result:**
  - Only high priority requests shown
  - Visual indicator for priority level
- **Verification:** Filter works correctly

---

### AP-005: Communications Management
**Priority:** Medium  
**Category:** Messaging

#### Test Case 1: Create Announcement
- **Steps:**
  1. Navigate to "Communications"
  2. Click "New Announcement"
  3. Fill form:
     - Title: "Building Maintenance Notice"
     - Category: "Maintenance"
     - Message: "Scheduled maintenance on Jan 25"
  4. Click "Publish"
- **Expected Result:**
  - Announcement published successfully
  - Visible to all tenants immediately
  - Appears on tenant dashboards
- **Verification:** All tenants see announcement

#### Test Case 2: Edit Announcement
- **Steps:**
  1. Click "Edit" on existing announcement
  2. Modify message
  3. Save
- **Expected Result:**
  - Changes saved
  - Updated message visible to tenants
- **Verification:** Timestamp shows "last updated"

#### Test Case 3: Delete Announcement
- **Steps:**
  1. Click "Delete" on announcement
  2. Confirm deletion
- **Expected Result:**
  - Announcement removed
  - No longer visible to tenants
- **Verification:** Cannot be recovered

---

### AP-006: Dashboard Analytics
**Priority:** Medium  
**Category:** Reporting

#### Test Case 1: View Key Metrics
- **Steps:**
  1. Login and view admin dashboard
- **Expected Result:**
  - Displays summary cards:
    - Total tenants
    - Total units (occupied/vacant)
    - Monthly revenue
    - Pending maintenance requests
    - Outstanding payments
  - Charts/graphs for trends
- **Verification:** Numbers match detailed views

#### Test Case 2: Recent Activity
- **Steps:**
  1. Check recent activity feed on dashboard
- **Expected Result:**
  - Shows last 10 activities
  - Types: new payments, new requests, new tenants
  - Timestamp for each
- **Verification:** Activity log is chronological

---

## Public Website Test Scenarios

### PW-001: Homepage
**Priority:** High  
**Category:** UI/UX

#### Test Case 1: Homepage Load
- **Steps:**
  1. Navigate to http://localhost:8000/
- **Expected Result:**
  - Hero section loads with featured image
  - "Featured Apartments" section displays
  - Amenities overview visible
  - WhatsApp button floats on right
  - All images load properly
- **Verification:** Page loads in < 3 seconds

#### Test Case 2: Navigation Menu
- **Steps:**
  1. Test all navigation links
- **Expected Result:**
  - All links work correctly
  - Active page highlighted in menu
  - Mobile menu toggles properly
- **Verification:** No broken links

---

### PW-002: Apartments Listing
**Priority:** High  
**Category:** Product Display

#### Test Case 1: View All Apartments
- **Steps:**
  1. Click "Apartments" in navigation
- **Expected Result:**
  - Grid/list of apartments displayed
  - Each shows: photo, title, bedrooms, bathrooms, price
  - "View Details" button for each
- **Verification:** All active apartments shown

#### Test Case 2: Filter Apartments
- **Steps:**
  1. Use filter sidebar
  2. Select: 2 bedrooms, price range 200k-400k
  3. Apply filters
- **Expected Result:**
  - Results update to show matching apartments only
  - Count shows number of results
  - Can clear filters
- **Verification:** Filtering logic correct

#### Test Case 3: Apartment Detail Page
- **Steps:**
  1. Click "View Details" on apartment
- **Expected Result:**
  - Detail page loads
  - Image gallery with lightbox
  - Full description, amenities list
  - Pricing information
  - "Book Now" or "Inquire" button
  - WhatsApp contact button
- **Verification:** All apartment data displayed

---

### PW-003: Booking System
**Priority:** Critical  
**Category:** Conversion

#### Test Case 1: Initiate Booking
- **Steps:**
  1. From apartment detail page, click "Book Now"
- **Expected Result:**
  - Redirect to booking form
  - Apartment pre-selected
  - Form fields: name, email, phone, move-in date, message
- **Verification:** Apartment ID passed correctly

#### Test Case 2: Submit Booking Request
- **Steps:**
  1. Fill booking form with valid data
  2. Select move-in date
  3. Click "Submit Request"
- **Expected Result:**
  - Success message: "Booking request submitted"
  - Confirmation email sent to user
  - Admin receives notification
  - Request appears in admin bookings
- **Verification:** All parties notified

#### Test Case 3: Form Validation
- **Steps:**
  1. Try to submit with empty required fields
- **Expected Result:**
  - Validation errors shown
  - Highlights missing fields
  - Form doesn't submit until valid
- **Verification:** All required fields enforced

---

### PW-004: Contact Form
**Priority:** High  
**Category:** Communication

#### Test Case 1: Submit Inquiry
- **Steps:**
  1. Navigate to Contact page
  2. Fill form: name, email, subject, message
  3. Submit
- **Expected Result:**
  - Success message displayed
  - Email sent to admin
  - Copy sent to user
  - Inquiry saved in admin panel
- **Verification:** Admin sees inquiry

#### Test Case 2: WhatsApp Integration
- **Steps:**
  1. Click floating WhatsApp button
- **Expected Result:**
  - Opens WhatsApp (web or app)
  - Pre-filled message
  - Correct business number
- **Verification:** WhatsApp link format correct

#### Test Case 3: Click-to-Call
- **Steps:**
  1. Click phone number on contact page
- **Expected Result:**
  - Triggers phone dialer on mobile
  - Shows number on desktop
- **Verification:** tel: link works

---

### PW-005: Gallery
**Priority:** Medium  
**Category:** Visual Content

#### Test Case 1: Gallery Page
- **Steps:**
  1. Navigate to Gallery
- **Expected Result:**
  - Masonry/grid layout of images
  - Lazy loading implemented
  - Lightbox on click
- **Verification:** All images load

#### Test Case 2: Lightbox Functionality
- **Steps:**
  1. Click on gallery image
- **Expected Result:**
  - Opens in lightbox overlay
  - Can navigate next/previous
  - Close button works
  - ESC key closes lightbox
- **Verification:** Smooth transitions

---

### PW-006: Location & Map
**Priority:** Medium  
**Category:** Information

#### Test Case 1: View Location
- **Steps:**
  1. Navigate to Location page
- **Expected Result:**
  - Google Maps embedded and interactive
  - Address displayed
  - "Get Directions" link works
  - Nearby amenities listed
- **Verification:** Map loads with correct marker

---

## Integration Test Scenarios

### INT-001: Cross-System Workflows
**Priority:** Critical  
**Category:** End-to-End

#### Test Case 1: Visitor to Tenant Journey
- **Steps:**
  1. Visit public website as new visitor
  2. Browse apartments
  3. Submit booking request
  4. Admin receives and approves
  5. Admin creates tenant account
  6. Tenant receives credentials
  7. Tenant logs into portal
- **Expected Result:**
  - Seamless flow from inquiry to tenant
  - All notifications sent
  - Data consistent across systems
- **Verification:** Complete audit trail

#### Test Case 2: Payment Recording Flow
- **Steps:**
  1. Admin records payment for tenant
  2. Tenant's balance updates
  3. Payment appears in tenant portal
  4. Receipt available for download
- **Expected Result:**
  - Balance calculations correct
  - Receipt generated automatically
  - All timestamps accurate
- **Verification:** Financial data consistent

#### Test Case 3: Maintenance Request Lifecycle
- **Steps:**
  1. Tenant submits request
  2. Admin receives notification
  3. Admin assigns and updates status
  4. Tenant sees updates in real-time
  5. Request completed and closed
- **Expected Result:**
  - Status changes synchronized
  - All parties notified at each step
  - Complete audit trail
- **Verification:** No data loss or sync issues

---

### INT-002: Email Notifications
**Priority:** High  
**Category:** Communication

#### Test Case 1: Booking Confirmation Email
- **Steps:**
  1. Submit booking from public site
- **Expected Result:**
  - User receives confirmation email
  - Email contains: booking details, next steps, contact info
  - Admin receives copy
- **Verification:** SMTP logs show successful send

#### Test Case 2: Tenant Welcome Email
- **Steps:**
  1. Admin creates new tenant
- **Expected Result:**
  - Tenant receives welcome email
  - Includes: login credentials, portal URL, instructions
  - Credentials work for login
- **Verification:** Email delivered within 1 minute

---

## Security Test Scenarios

### SEC-001: Authentication Security
**Priority:** Critical  
**Category:** Security

#### Test Case 1: Password Hashing
- **Steps:**
  1. Create new tenant account
  2. Check database for password storage
- **Expected Result:**
  - Password stored as bcrypt hash
  - Original password not visible in DB
  - Hash is unique for each user
- **Verification:** Cannot reverse engineer password

#### Test Case 2: Session Security
- **Steps:**
  1. Login and capture session cookie
  2. Inspect cookie attributes
- **Expected Result:**
  - Cookie has HttpOnly flag
  - Secure flag set (if HTTPS)
  - SameSite attribute configured
- **Verification:** Session cookie secure

#### Test Case 3: Brute Force Protection
- **Steps:**
  1. Attempt login 10 times with wrong password
- **Expected Result:**
  - Account locked after X failed attempts OR
  - Rate limiting applied (increasing delays)
  - Admin notified of suspicious activity
- **Verification:** Protection mechanism active

---

### SEC-002: Authorization
**Priority:** Critical  
**Category:** Security

#### Test Case 1: Tenant Data Isolation
- **Steps:**
  1. Login as Tenant A
  2. Try to access Tenant B's data via URL manipulation
- **Expected Result:**
  - Access denied
  - 403 error or redirect
  - No data leakage
- **Verification:** Authorization checked on every request

#### Test Case 2: Admin Access Control
- **Steps:**
  1. Logout admin
  2. Try to access admin URLs directly
- **Expected Result:**
  - Redirect to login page
  - No admin pages accessible
- **Verification:** All admin routes protected

---

### SEC-003: Input Validation
**Priority:** High  
**Category:** Security

#### Test Case 1: SQL Injection Prevention
- **Steps:**
  1. Try to inject SQL in form fields: `' OR '1'='1`
  2. Submit forms with SQL syntax
- **Expected Result:**
  - Input sanitized
  - Query uses prepared statements
  - No SQL error displayed
  - No unauthorized access
- **Verification:** Database not compromised

#### Test Case 2: XSS Prevention
- **Steps:**
  1. Submit form with: `<script>alert('XSS')</script>`
  2. View submitted data in admin panel
- **Expected Result:**
  - Script tags escaped
  - No JavaScript execution
  - Data displayed safely
- **Verification:** htmlspecialchars applied

#### Test Case 3: File Upload Security
- **Steps:**
  1. Try to upload malicious file (e.g., .php file as image)
  2. Try to upload oversized file
- **Expected Result:**
  - File type validation rejects invalid types
  - File size limit enforced
  - Files stored outside web root OR with safe permissions
- **Verification:** Only allowed file types accepted

---

### SEC-004: CSRF Protection
**Priority:** High  
**Category:** Security

#### Test Case 1: CSRF Token Validation
- **Steps:**
  1. Submit form without CSRF token
  2. Submit with invalid token
- **Expected Result:**
  - Request rejected
  - Error message shown
  - Action not performed
- **Verification:** All state-changing operations protected

---

## Performance Test Scenarios

### PERF-001: Page Load Speed
**Priority:** Medium  
**Category:** Performance

#### Test Case 1: Homepage Load Time
- **Steps:**
  1. Clear browser cache
  2. Load homepage
  3. Measure page load time
- **Expected Result:**
  - Loads in < 3 seconds
  - First Contentful Paint < 1.5s
  - Largest Contentful Paint < 2.5s
- **Verification:** Use browser DevTools Performance tab

#### Test Case 2: Lazy Loading
- **Steps:**
  1. Load page with many images
  2. Monitor network requests
- **Expected Result:**
  - Images load as user scrolls
  - Initial page load faster
  - Only visible images loaded first
- **Verification:** Network tab shows delayed image loads

---

### PERF-002: Database Performance
**Priority:** Medium  
**Category:** Performance

#### Test Case 1: Query Optimization
- **Steps:**
  1. Load page with complex queries (e.g., admin dashboard)
  2. Check query execution time
- **Expected Result:**
  - Queries use indexes
  - Execution time < 100ms per query
  - No N+1 query problems
- **Verification:** Database slow query log

---

## Browser Compatibility Testing

### BC-001: Cross-Browser Testing
**Priority:** High  
**Category:** Compatibility

#### Test Matrix
Test all critical user flows in:
- ✅ Chrome (latest 2 versions)
- ✅ Firefox (latest 2 versions)
- ✅ Safari (latest 2 versions)
- ✅ Edge (latest 2 versions)

#### Test Cases per Browser
1. Login flow (tenant & admin)
2. Form submissions
3. Image gallery/lightbox
4. Navigation menu
5. Responsive design breakpoints
6. JavaScript functionality
7. CSS rendering

**Expected Result:** Consistent behavior across all browsers

---

## Mobile Responsiveness Testing

### MR-001: Mobile Devices
**Priority:** High  
**Category:** Responsive Design

#### Device Categories to Test
1. **Small phones** (320px - 375px)
2. **Standard phones** (375px - 414px)
3. **Large phones** (414px - 480px)
4. **Tablets portrait** (768px - 834px)
5. **Tablets landscape** (1024px - 1366px)

#### Test Cases
1. **Navigation**
   - Mobile menu opens/closes
   - All links accessible
   - Touch targets adequate (min 44x44px)

2. **Forms**
   - Input fields properly sized
   - Keyboard doesn't obscure fields
   - Submit buttons accessible
   - Validation messages visible

3. **Images**
   - Properly scaled
   - No horizontal scrolling
   - Lightbox works on touch

4. **Tables**
   - Responsive or scrollable
   - Data readable
   - Actions accessible

5. **Touch Interactions**
   - Buttons tappable
   - Swipe gestures work
   - No hover-dependent functionality

**Verification:** Test on physical devices + browser DevTools

---

## Test Execution Tracking

### Test Run Template

```markdown
**Test Run Date:** YYYY-MM-DD
**Test Scenario:** [ID - Name]
**Environment:** [Local/Staging/Production]
**Tester:** [Name]

| Test Case | Status | Notes | Screenshot |
|-----------|--------|-------|------------|
| TC-001    | ✅ Pass |       |            |
| TC-002    | ❌ Fail | Bug#123 | link      |
| TC-003    | ⏸️ Blocked | Waiting for data | |
```

---

## Bug Report Template

```markdown
**Bug ID:** BUG-###
**Severity:** Critical / High / Medium / Low
**Priority:** P0 / P1 / P2 / P3
**Reported By:** [Name]
**Date:** YYYY-MM-DD

**Test Scenario:** [Related scenario]
**Test Case:** [Related test case]

**Environment:**
- OS: [Windows 11 / macOS / etc.]
- Browser: [Chrome 120.0]
- Screen Size: [1920x1080]

**Steps to Reproduce:**
1. 
2. 
3. 

**Expected Result:**


**Actual Result:**


**Screenshots/Videos:**


**Additional Notes:**

```

---

## Smoke Test Checklist (Quick Verification)

Use this for rapid testing after deployments:

- [ ] Public homepage loads
- [ ] Tenant login works
- [ ] Admin login works
- [ ] Apartment listing displays
- [ ] Booking form submits
- [ ] Contact form submits
- [ ] Tenant can view payments
- [ ] Tenant can submit maintenance request
- [ ] Admin can view dashboard
- [ ] Admin can add/edit tenant
- [ ] No console errors
- [ ] No 404 errors in Network tab

**Time Estimate:** 10-15 minutes

---

## Regression Test Suite

Run before every release:

1. All Authentication scenarios (TP-001, AP-001)
2. All CRUD operations (tenants, payments, maintenance)
3. All form submissions (booking, contact, maintenance)
4. All security scenarios (SEC-001 to SEC-004)
5. Critical user journeys (INT-001)

**Time Estimate:** 2-3 hours

---

## Test Automation Recommendations

### Priority for Automation
1. **High Priority:**
   - Login flows (tenant & admin)
   - Form validations
   - CRUD operations
   - Security tests (SQL injection, XSS)

2. **Medium Priority:**
   - Email notifications
   - Payment calculations
   - Document downloads
   - Workflows

3. **Low Priority:**
   - UI styling
   - Browser compatibility
   - Mobile responsiveness

### Suggested Tools
- **E2E Testing:** Cypress, Playwright, Selenium
- **API Testing:** Postman, REST Assured
- **Performance:** Lighthouse, JMeter
- **Security:** OWASP ZAP, Burp Suite

---

## Appendix

### Test Data Requirements

#### Tenants
- At least 3 tenants with different payment statuses
- At least 1 tenant with no payments
- At least 1 tenant with overdue payment
- At least 1 tenant with upcoming payment

#### Payments
- Variety of payment methods (Cash, Bank Transfer, Mobile Money)
- Different statuses (Paid, Pending, Failed)
- Different date ranges (current month, last 3 months, older)

#### Maintenance Requests
- Different priorities (Low, Medium, High, Urgent)
- Different statuses (Pending, In Progress, Completed, Cancelled)
- Different categories (Plumbing, Electrical, Cleaning, etc.)

#### Documents
- Lease agreements (at least 2 per tenant)
- Payment receipts (matching payment records)
- Various file sizes

### Glossary

- **Mock Data:** Sample data from `db-mock.php` used for testing without database
- **Session Timeout:** Default 1 hour of inactivity
- **RWF:** Rwandan Franc (currency)
- **CRUD:** Create, Read, Update, Delete operations
- **XSS:** Cross-Site Scripting
- **CSRF:** Cross-Site Request Forgery
- **SQL Injection:** Malicious SQL query injection attack

---

**Document End**

For questions or updates to test scenarios, contact the development team.
