-- Selah Apartment Website Database Schema
-- Production-ready MySQL database structure

-- Create database (if needed)
CREATE DATABASE IF NOT EXISTS selah_apartment CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE selah_apartment;

-- Drop existing tables (for clean install)
DROP TABLE IF EXISTS documents;
DROP TABLE IF EXISTS maintenance_requests;
DROP TABLE IF EXISTS communications;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS tenants;
DROP TABLE IF EXISTS inquiries;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS apartment_images;
DROP TABLE IF EXISTS apartments;
DROP TABLE IF EXISTS gallery_images;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS admin_users;

-- Admin users table
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100),
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active TINYINT(1) DEFAULT 1,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Apartments table
CREATE TABLE apartments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) UNIQUE NOT NULL,
    type ENUM('studio', 'one_bedroom', 'two_bedroom', 'three_bedroom', 'penthouse') NOT NULL,
    description TEXT,
    short_description VARCHAR(255),
    price_per_night DECIMAL(10, 2),
    price_per_month DECIMAL(10, 2),
    bedrooms INT DEFAULT 0,
    bathrooms INT DEFAULT 0,
    area_sqm DECIMAL(8, 2),
    floor_number INT,
    max_guests INT DEFAULT 2,
    features TEXT COMMENT 'JSON array of features',
    is_available TINYINT(1) DEFAULT 1,
    is_featured TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    view_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_type (type),
    INDEX idx_available (is_available),
    INDEX idx_featured (is_featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Apartment images table
CREATE TABLE apartment_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apartment_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(255),
    is_primary TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (apartment_id) REFERENCES apartments(id) ON DELETE CASCADE,
    INDEX idx_apartment (apartment_id),
    INDEX idx_primary (is_primary)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Gallery images table
CREATE TABLE gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    image_path VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(50) DEFAULT 'general',
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact inquiries table
CREATE TABLE inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    inquiry_type ENUM('general', 'booking', 'complaint', 'suggestion') DEFAULT 'general',
    status ENUM('new', 'read', 'responded', 'closed') DEFAULT 'new',
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_type (inquiry_type),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bookings table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apartment_id INT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guests INT DEFAULT 1,
    special_requests TEXT,
    total_price DECIMAL(10, 2),
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
-- tenants table
CREATE TABLE tenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    apartment_id INT,
    unit_number VARCHAR(20),
    lease_start DATE,
    lease_end DATE,
    security_deposit DECIMAL(12, 2) DEFAULT 0,
    monthly_rent DECIMAL(12, 2) DEFAULT 0,
    balance DECIMAL(12, 2) DEFAULT 0,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (apartment_id) REFERENCES apartments(id) ON DELETE SET NULL,
    INDEX idx_tenant_email (email),
    INDEX idx_tenant_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- payments table
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    amount DECIMAL(12, 2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    reference_number VARCHAR(100),
    proof_of_payment VARCHAR(255) COMMENT 'Path to uploaded proof file',
    status ENUM('pending', 'completed', 'failed', 'reversed') DEFAULT 'completed',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    INDEX idx_payment_tenant (tenant_id),
    INDEX idx_payment_date (payment_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- communications table
CREATE TABLE communications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    title_en VARCHAR(200),
    title_rw VARCHAR(200),
    title_fr VARCHAR(200),
    message TEXT NOT NULL,
    message_en TEXT,
    message_rw TEXT,
    message_fr TEXT,
    category ENUM('general', 'maintenance', 'billing', 'emergency') DEFAULT 'general',
    target_tenants VARCHAR(50) DEFAULT 'all' COMMENT 'all, or specific apartment_id/tenant_id',
    is_urgent TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_comm_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- maintenance_requests table
CREATE TABLE maintenance_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    apartment_id INT,
    unit_number VARCHAR(20),
    issue_type VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('pending', 'in-progress', 'completed', 'cancelled') DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high', 'emergency') DEFAULT 'medium',
    admin_notes TEXT,
    resolved_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    INDEX idx_m_tenant (tenant_id),
    INDEX idx_m_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- documents table
CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    type VARCHAR(50) COMMENT 'lease, receipt, notice, etc',
    file_name VARCHAR(255) NOT NULL,
    file_size INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    INDEX idx_doc_tenant (tenant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Settings table
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type VARCHAR(20) DEFAULT 'text',
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user
-- Password: ChangeMe123! (MUST be changed after first login)
INSERT INTO admin_users (username, password, email, full_name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@selahapartment.com', 'System Administrator');

-- Insert sample apartments
INSERT INTO apartments (name, slug, type, description, short_description, price_per_night, price_per_month, bedrooms, bathrooms, area_sqm, floor_number, max_guests, features, is_available, is_featured, sort_order) VALUES
('Deluxe Studio', 'deluxe-studio', 'studio', 'Modern studio apartment perfect for singles or couples. Features a spacious living area with a queen-sized bed, fully equipped kitchenette, and contemporary bathroom. Located on the 2nd floor with excellent natural lighting and city views.', 'Cozy studio with modern amenities and city views', 35000.00, 800000.00, 0, 1, 35.00, 2, 2, '["Wi-Fi", "Air Conditioning", "Smart TV", "Kitchenette", "Work Desk", "Wardrobe", "24/7 Security"]', 1, 1, 1),

('One Bedroom Premium', 'one-bedroom-premium', 'one_bedroom', 'Spacious one-bedroom apartment featuring a separate bedroom with king-sized bed, large living room, fully equipped kitchen, and modern bathroom. Perfect for small families or professionals seeking comfort and convenience. Includes a balcony with stunning views.', 'Spacious 1-bedroom with balcony and premium finishes', 50000.00, 1200000.00, 1, 1, 55.00, 3, 3, '["Wi-Fi", "Air Conditioning", "Smart TV", "Full Kitchen", "Balcony", "Work Desk", "Washer", "24/7 Security", "Parking"]', 1, 1, 2),

('Two Bedroom Family Suite', 'two-bedroom-family', 'two_bedroom', 'Ideal family apartment with two spacious bedrooms, large living and dining area, fully equipped modern kitchen, and two bathrooms. Master bedroom includes en-suite bathroom. Perfect for families or groups traveling together. Features include balcony and ample storage.', 'Perfect for families with 2 bedrooms and 2 bathrooms', 70000.00, 1800000.00, 2, 2, 85.00, 4, 5, '["Wi-Fi", "Air Conditioning", "Smart TV", "Full Kitchen", "2 Balconies", "Work Desk", "Washer", "Dining Area", "24/7 Security", "Parking", "Kids Friendly"]', 1, 1, 3),

('Executive Studio Plus', 'executive-studio-plus', 'studio', 'Premium studio apartment designed for business travelers. Features high-end finishes, dedicated work area with ergonomic chair, high-speed internet, and modern appliances. Located on a quiet floor with excellent privacy and professional atmosphere.', 'Premium studio ideal for business professionals', 40000.00, 950000.00, 0, 1, 42.00, 5, 2, '["High-Speed Wi-Fi", "Air Conditioning", "Smart TV", "Premium Kitchenette", "Executive Work Station", "Wardrobe", "Coffee Maker", "24/7 Security"]', 1, 0, 4),

('Three Bedroom Penthouse', 'three-bedroom-penthouse', 'three_bedroom', 'Luxury penthouse apartment on the top floor. Features three spacious bedrooms with the master suite including walk-in closet and en-suite bathroom, expansive living area, gourmet kitchen, three bathrooms, and a large private terrace. Premium finishes throughout with panoramic views of Kigali.', 'Luxury penthouse with 3 bedrooms and private terrace', 120000.00, 3000000.00, 3, 3, 150.00, 6, 7, '["Wi-Fi", "Air Conditioning", "Smart TVs", "Gourmet Kitchen", "Private Terrace", "Walk-in Closet", "Washer/Dryer", "Dining Area", "Master Suite", "Panoramic Views", "24/7 Security", "2 Parking Spaces", "Premium Finishes"]', 1, 1, 5);

-- Insert sample apartment images (using placeholder paths)
INSERT INTO apartment_images (apartment_id, image_path, caption, is_primary, sort_order) VALUES
(1, 'uploads/apartments/deluxe-studio-1.jpg', 'Spacious living area', 1, 1),
(1, 'uploads/apartments/deluxe-studio-2.jpg', 'Modern kitchenette', 0, 2),
(1, 'uploads/apartments/deluxe-studio-3.jpg', 'Contemporary bathroom', 0, 3),
(2, 'uploads/apartments/one-bedroom-1.jpg', 'Living room overview', 1, 1),
(2, 'uploads/apartments/one-bedroom-2.jpg', 'Master bedroom', 0, 2),
(2, 'uploads/apartments/one-bedroom-3.jpg', 'Balcony view', 0, 3),
(3, 'uploads/apartments/two-bedroom-1.jpg', 'Spacious living area', 1, 1),
(3, 'uploads/apartments/two-bedroom-2.jpg', 'Master bedroom', 0, 2),
(3, 'uploads/apartments/two-bedroom-3.jpg', 'Second bedroom', 0, 3),
(4, 'uploads/apartments/executive-studio-1.jpg', 'Work area and living space', 1, 1),
(4, 'uploads/apartments/executive-studio-2.jpg', 'Executive workspace', 0, 2),
(5, 'uploads/apartments/penthouse-1.jpg', 'Expansive living room', 1, 1),
(5, 'uploads/apartments/penthouse-2.jpg', 'Gourmet kitchen', 0, 2),
(5, 'uploads/apartments/penthouse-3.jpg', 'Private terrace', 0, 3);

-- Insert sample gallery images
INSERT INTO gallery_images (title, image_path, description, category, sort_order) VALUES
('Building Exterior', 'uploads/gallery/building-exterior.jpg', 'Front view of Selah Apartment', 'building', 1),
('Lobby Area', 'uploads/gallery/lobby.jpg', 'Modern and welcoming lobby', 'building', 2),
('Swimming Pool', 'uploads/gallery/pool.jpg', 'Rooftop swimming pool', 'amenities', 3),
('Fitness Center', 'uploads/gallery/gym.jpg', 'Fully equipped fitness center', 'amenities', 4),
('Parking Area', 'uploads/gallery/parking.jpg', 'Secure covered parking', 'amenities', 5),
('Night View', 'uploads/gallery/night-view.jpg', 'Building illuminated at night', 'building', 6);

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'Selah Apartment', 'text', 'Website name'),
('site_tagline', 'Your Home Away From Home in Nyarugunga', 'text', 'Website tagline'),
('contact_email', 'info@selahapartment.com', 'email', 'Contact email address'),
('contact_phone', '+250 788 123 456', 'text', 'Primary phone number'),
('whatsapp_number', '+250788123456', 'text', 'WhatsApp number (no spaces or +)'),
('address', 'Nyarugunga, Kigali, Rwanda', 'text', 'Physical address'),
('google_maps_embed', '', 'textarea', 'Google Maps embed code'),
('facebook_url', '', 'url', 'Facebook page URL'),
('instagram_url', '', 'url', 'Instagram profile URL'),
('twitter_url', '', 'url', 'Twitter profile URL'),
('office_hours', 'Monday - Sunday: 8:00 AM - 8:00 PM', 'text', 'Office hours'),
('enable_bookings', '1', 'boolean', 'Enable online booking system'),
('currency_symbol', 'RWF', 'text', 'Currency symbol'),
('timezone', 'Africa/Kigali', 'text', 'Site timezone'),
('meta_description', 'Selah Apartment offers modern, fully-furnished apartments in Nyarugunga, Kigali. Perfect for short and long-term stays with premium amenities.', 'textarea', 'Site meta description'),
('meta_keywords', 'apartment, rental, Kigali, Nyarugunga, accommodation, furnished apartment, short term rental', 'textarea', 'Site meta keywords');

-- Create views for reporting
CREATE OR REPLACE VIEW v_apartment_stats AS
SELECT 
    a.id,
    a.name,
    a.type,
    COUNT(DISTINCT b.id) as total_bookings,
    SUM(CASE WHEN b.status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_bookings,
    a.view_count,
    (SELECT COUNT(*) FROM apartment_images WHERE apartment_id = a.id) as image_count
FROM apartments a
LEFT JOIN bookings b ON a.id = b.apartment_id
GROUP BY a.id;

CREATE OR REPLACE VIEW v_recent_inquiries AS
SELECT 
    id,
    name,
    email,
    phone,
    subject,
    LEFT(message, 100) as message_preview,
    inquiry_type,
    status,
    created_at
FROM inquiries
ORDER BY created_at DESC
LIMIT 50;

-- Stored procedure for getting available apartments by date range
DELIMITER //
CREATE PROCEDURE sp_get_available_apartments(
    IN p_check_in DATE,
    IN p_check_out DATE
)
BEGIN
    SELECT 
        a.*,
        (SELECT image_path FROM apartment_images WHERE apartment_id = a.id AND is_primary = 1 LIMIT 1) as primary_image
    FROM apartments a
    WHERE a.is_available = 1
    AND a.id NOT IN (
        SELECT DISTINCT apartment_id 
        FROM bookings 
        WHERE status IN ('confirmed', 'pending')
        AND (
            (check_in BETWEEN p_check_in AND p_check_out)
            OR (check_out BETWEEN p_check_in AND p_check_out)
            OR (check_in <= p_check_in AND check_out >= p_check_out)
        )
    )
    ORDER BY a.sort_order, a.price_per_night;
END //
DELIMITER ;

-- Indexes for optimization
CREATE INDEX idx_bookings_dates ON bookings(check_in, check_out, status);
CREATE INDEX idx_apartments_availability ON apartments(is_available, is_featured);
CREATE INDEX idx_inquiries_status_date ON inquiries(status, created_at);

-- Full-text search indexes
ALTER TABLE apartments ADD FULLTEXT INDEX ft_apartment_search (name, description, short_description);
ALTER TABLE inquiries ADD FULLTEXT INDEX ft_inquiry_search (name, email, message);

-- Trigger to update apartment view count
DELIMITER //
CREATE TRIGGER tr_update_apartment_views
BEFORE UPDATE ON apartments
FOR EACH ROW
BEGIN
    IF NEW.view_count <> OLD.view_count THEN
        SET NEW.updated_at = CURRENT_TIMESTAMP;
    END IF;
END //
DELIMITER ;

-- Insert sample tenants
INSERT INTO tenants (email, password_hash, first_name, last_name, phone, apartment_id, unit_number, lease_start, lease_end, security_deposit, monthly_rent, balance, status) VALUES
('john.doe@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John', 'Doe', '+250788123456', 1, '101', '2024-01-01', '2025-01-01', 800000.00, 800000.00, 0, 'active'),
('jane.smith@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane', 'Smith', '+250788234567', 2, '203', '2024-02-01', '2025-02-01', 1200000.00, 1200000.00, 0, 'active');

-- Insert sample payments
INSERT INTO payments (tenant_id, amount, payment_date, payment_method, reference_number, status, notes) VALUES
(1, 800000.00, '2024-01-05', 'Bank Transfer', 'TRX001234', 'completed', 'January rent'),
(1, 800000.00, '2024-02-03', 'Mobile Money', 'MTN789456', 'completed', 'February rent'),
(2, 1200000.00, '2024-02-01', 'Bank Transfer', 'TRX005678', 'completed', 'February rent'),
(2, 1200000.00, '2024-03-01', 'Mobile Money', 'AIRTL123456', 'completed', 'March rent');

-- Insert sample communications
INSERT INTO communications (title, title_en, title_rw, title_fr, message, message_en, message_rw, message_fr, category, target_tenants, is_urgent) VALUES
('Water Maintenance', 'Water Maintenance Scheduled', 'Gahunda yo Gusana Amazi', 'Entretien de l\'Eau Programmé', 'Water shutdown Jan 25, 9AM-2PM', 'Water will be shut off on January 25th from 9 AM to 2 PM for maintenance.', 'Amazi azahagarikwa ku wa 25 Mutarama kuva saa 3 kugeza saa 8 kubera gusana.', 'L\'eau sera coupée le 25 janvier de 9h à 14h pour maintenance.', 'maintenance', 'all', 1);

-- Database setup complete
SELECT 'Database schema created successfully!' as Status;
