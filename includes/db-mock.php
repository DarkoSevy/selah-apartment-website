<?php
/**
 * Mock Database Class for Quick Testing
 * This file bypasses the database connection and provides sample data
 */

class Database {
    private static $instance = null;
    private $mockData = [];
    private $lastQuery = '';
    private $boundParams = [];
    private $storageFile;

    private function __construct() {
        $this->storageFile = __DIR__ . '/storage/mock_db.json';
        
        if (file_exists($this->storageFile)) {
            $this->mockData = json_decode(file_get_contents($this->storageFile), true);
        } else {
            $this->setupMockData();
            $this->saveToFile();
        }
    }
    
    private function saveToFile() {
        // Ensure directory exists
        if (!is_dir(dirname($this->storageFile))) {
            mkdir(dirname($this->storageFile), 0755, true);
        }
        file_put_contents($this->storageFile, json_encode($this->mockData, JSON_PRETTY_PRINT));
    }
    
    private function saveToSession() {
        $this->saveToFile();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function setupMockData() {
        // Mock apartments - expanded list
        $this->mockData['apartments'] = [
            [
                'id' => 1,
                'name' => 'Deluxe Studio',
                'slug' => 'deluxe-studio',
                'type' => 'studio',
                'description' => 'Modern studio apartment perfect for singles or couples. Features a spacious living area with a queen-sized bed, fully equipped kitchenette, and contemporary bathroom.',
                'short_description' => 'Cozy studio with modern amenities and city views',
                'price_per_night' => 35000,
                'price_per_month' => 800000,
                'bedrooms' => 0,
                'bathrooms' => 1,
                'area_sqm' => 35,
                'floor_number' => 2,
                'max_guests' => 2,
                'is_available' => 1,
                'is_featured' => 1,
                'sort_order' => 1,
                'primary_image' => '/assets/images/apartment-1.jpg',
                'image_count' => 3
            ],
            [
                'id' => 2,
                'name' => 'One Bedroom Premium',
                'slug' => 'one-bedroom-premium',
                'type' => 'one_bedroom',
                'description' => 'Spacious one-bedroom apartment featuring a separate bedroom with king-sized bed, large living room, fully equipped kitchen, and modern bathroom.',
                'short_description' => 'Spacious 1-bedroom with balcony and premium finishes',
                'price_per_night' => 50000,
                'price_per_month' => 1200000,
                'bedrooms' => 1,
                'bathrooms' => 1,
                'area_sqm' => 55,
                'floor_number' => 3,
                'max_guests' => 3,
                'is_available' => 1,
                'is_featured' => 1,
                'sort_order' => 2,
                'primary_image' => '/assets/images/apartment-3.jpg',
                'image_count' => 4
            ],
            [
                'id' => 3,
                'name' => 'Two Bedroom Family Suite',
                'slug' => 'two-bedroom-family',
                'type' => 'two_bedroom',
                'description' => 'Ideal family apartment with two spacious bedrooms, large living and dining area, fully equipped modern kitchen, and two bathrooms.',
                'short_description' => 'Perfect for families with 2 bedrooms and 2 bathrooms',
                'price_per_night' => 70000,
                'price_per_month' => 1800000,
                'bedrooms' => 2,
                'bathrooms' => 2,
                'area_sqm' => 85,
                'floor_number' => 4,
                'max_guests' => 5,
                'is_available' => 1,
                'is_featured' => 1,
                'sort_order' => 3,
                'primary_image' => '/assets/images/apartment-2.jpg',
                'image_count' => 5
            ],
            [
                'id' => 4,
                'name' => 'Executive Studio Plus',
                'slug' => 'executive-studio-plus',
                'type' => 'studio',
                'description' => 'Premium studio apartment designed for business travelers.',
                'short_description' => 'Premium studio ideal for business professionals',
                'price_per_night' => 40000,
                'price_per_month' => 950000,
                'bedrooms' => 0,
                'bathrooms' => 1,
                'area_sqm' => 42,
                'floor_number' => 5,
                'max_guests' => 2,
                'is_available' => 1,
                'is_featured' => 0,
                'sort_order' => 4,
                'primary_image' => '/assets/images/apartment-4.jpg',
                'image_count' => 3
            ],
            [
                'id' => 5,
                'name' => 'Three Bedroom Penthouse',
                'slug' => 'three-bedroom-penthouse',
                'type' => 'three_bedroom',
                'description' => 'Luxury penthouse apartment on the top floor.',
                'short_description' => 'Luxury penthouse with 3 bedrooms and private terrace',
                'price_per_night' => 120000,
                'price_per_month' => 3000000,
                'bedrooms' => 3,
                'bathrooms' => 3,
                'area_sqm' => 150,
                'floor_number' => 6,
                'max_guests' => 7,
                'is_available' => 1,
                'is_featured' => 0,
                'sort_order' => 5,
                'primary_image' => '/assets/images/apartment-1.jpg',
                'image_count' => 6
            ]
        ];
        
        // Tenant Management Tables
        $this->mockData['tenants'] = [
            [
                'id' => 1,
                'email' => 'john.doe@email.com',
                'password_hash' => password_hash('demo123', PASSWORD_BCRYPT),
                'first_name' => 'John',
                'last_name' => 'Doe',
                'phone' => '+250788123456',
                'apartment_id' => 1,
                'unit_number' => '101',
                'lease_start' => '2024-01-01',
                'lease_end' => '2025-01-01',
                'security_deposit' => 800000,
                'monthly_rent' => 800000,
                'balance' => -400000,
                'status' => 'active',
                'created_at' => '2024-01-01 10:00:00',
                'last_login' => null
            ],
            [
                'id' => 2,
                'email' => 'jane.smith@email.com',
                'password_hash' => password_hash('demo456', PASSWORD_BCRYPT),
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'phone' => '+250788234567',
                'apartment_id' => 2,
                'unit_number' => '203',
                'lease_start' => '2024-02-01',
                'lease_end' => '2025-02-01',
                'security_deposit' => 1200000,
                'monthly_rent' => 1200000,
                'balance' => 0,
                'status' => 'active',
                'created_at' => '2024-02-01 14:00:00',
                'last_login' => '2026-01-15 09:30:00'
            ]
        ];
        
        $this->mockData['payments'] = [
            ['id' => 1, 'tenant_id' => 1, 'amount' => 800000, 'payment_date' => '2024-01-05', 
             'payment_method' => 'Bank Transfer', 'reference_number' => 'TRX001234', 
             'status' => 'completed', 'notes' => 'January rent', 'created_at' => '2024-01-05 10:30:00'],
            ['id' => 2, 'tenant_id' => 1, 'amount' => 800000, 'payment_date' => '2024-02-03',
             'payment_method' => 'Mobile Money', 'reference_number' => 'MTN789456',
             'status' => 'completed', 'notes' => 'February rent', 'created_at' => '2024-02-03 15:20:00'],
            ['id' => 3, 'tenant_id' => 2, 'amount' => 1200000, 'payment_date' => '2024-02-01',
             'payment_method' => 'Bank Transfer', 'reference_number' => 'TRX005678',
             'status' => 'completed', 'notes' => 'February rent', 'created_at' => '2024-02-01 11:00:00'],
            ['id' => 4, 'tenant_id' => 2, 'amount' => 1200000, 'payment_date' => '2024-03-01',
             'payment_method' => 'Mobile Money', 'reference_number' => 'AIRTL123456',
             'status' => 'completed', 'notes' => 'March rent', 'created_at' => '2024-03-01 09:45:00']
        ];
        
        $this->mockData['communications'] = [
            ['id' => 1, 'title' => 'Water Maintenance', 'title_en' => 'Water Maintenance Scheduled',
             'title_rw' => 'Gahunda yo Gusana Amazi', 'title_fr' => 'Entretien de l\'Eau Programmé',
             'message' => 'Water shutdown Jan 25, 9AM-2PM', 'message_en' => 'Water will be shut off on January 25th from 9 AM to 2 PM for maintenance.',
             'message_rw' => 'Amazi azahagarikwa ku wa 25 Mutarama kuva saa 3 kugeza saa 8 kubera gusana.',
             'message_fr' => 'L\'eau sera coupée le 25 janvier de 9h à 14h pour maintenance.',
             'category' => 'maintenance', 'target_tenants' => 'all', 'is_urgent' => 1, 'created_at' => '2026-01-18 14:00:00'],
            ['id' => 2, 'title' => 'Rent Reminder', 'title_en' => 'Rent Payment Reminder',
             'title_rw' => 'Kwibutsa Kwishyura Ubukode', 'title_fr' => 'Rappel de Paiement',
             'message' => 'Rent due 5th of month', 'message_en' => 'Monthly rent is due by the 5th of each month.',
             'message_rw' => 'Ubukode bugomba kwishyurwa mbere ya 5 ya buri kwezi.',
             'message_fr' => 'Le loyer est dû avant le 5 de chaque mois.',
             'category' => 'billing', 'target_tenants' => 'all', 'is_urgent' => 0, 'created_at' => '2026-01-01 08:00:00'],
            ['id' => 3, 'title' => 'New Gym Equipment', 'title_en' => 'New Gym Equipment Available',
             'title_rw' => 'Ibikoresho bishya bya gym', 'title_fr' => 'Nouveaux Équipements Gym',
             'message' => 'New fitness equipment added', 'message_en' => 'We have added new fitness equipment to the gym.',
             'message_rw' => 'Twongeye ibikoresho bishya bya salle de sport.',
             'message_fr' => 'Nous avons ajouté de nouveaux équipements.',
             'category' => 'general', 'target_tenants' => 'all', 'is_urgent' => 0, 'created_at' => '2026-01-10 10:00:00']
        ];
        
        $this->mockData['maintenance_requests'] = [
            ['id' => 1, 'tenant_id' => 1, 'apartment_id' => 1, 'unit_number' => '101',
             'issue_type' => 'plumbing', 'description' => 'Kitchen sink leaking water. Urgent repair needed.',
             'status' => 'in-progress', 'priority' => 'high', 'created_at' => '2026-01-15 16:30:00',
             'resolved_at' => null, 'admin_notes' => 'Plumber scheduled for tomorrow'],
            ['id' => 2, 'tenant_id' => 2, 'apartment_id' => 2, 'unit_number' => '203',
             'issue_type' => 'electrical', 'description' => 'Bedroom light flickering',
             'status' => 'completed', 'priority' => 'medium', 'created_at' => '2026-01-10 11:00:00',
             'resolved_at' => '2026-01-12 14:30:00', 'admin_notes' => 'Replaced bulb, checked wiring']
        ];
        
        $this->mockData['admins'] = [
            ['id' => 1, 'email' => 'admin@selahapartment.com',
             'password_hash' => password_hash('admin123', PASSWORD_BCRYPT),
             'full_name' => 'Admin User', 'role' => 'super_admin',
             'created_at' => '2024-01-01 00:00:00', 'last_login' => null]
        ];
        
        // Documents for tenants
        $this->mockData['documents'] = [
            ['id' => 1, 'tenant_id' => 1, 'title' => 'Lease Agreement 2024',
             'description' => 'Annual lease agreement for Unit 101', 'type' => 'lease',
             'file_name' => 'lease_2024_unit101.pdf', 'file_size' => 245678,
             'created_at' => '2024-01-01 10:00:00'],
            ['id' => 2, 'tenant_id' => 1, 'title' => 'Payment Receipt - January 2024',
             'description' => 'Rent payment receipt for January', 'type' => 'receipt',
             'file_name' => 'receipt_jan2024.pdf', 'file_size' => 123456,
             'created_at' => '2024-01-05 10:30:00'],
            ['id' => 3, 'tenant_id' => 1, 'title' => 'Payment Receipt - February 2024',
             'description' => 'Rent payment receipt for February', 'type' => 'receipt',
             'file_name' => 'receipt_feb2024.pdf', 'file_size' => 123456,
             'created_at' => '2024-02-03 15:20:00'],
            ['id' => 4, 'tenant_id' => 2, 'title' => 'Lease Agreement 2024',
             'description' => 'Annual lease agreement for Unit 203', 'type' => 'lease',
             'file_name' => 'lease_2024_unit203.pdf', 'file_size' => 245678,
             'created_at' => '2024-02-01 14:00:00']
        ];
    }
    
    public function prepare($query) {
        // Store the query for execution
        $this->lastQuery = $query;
        $this->boundParams = [];
        return $this;
    }
    
    public function bind($param, $value, $type = null) {
        // Store bound parameters
        $this->boundParams[$param] = $value;
        return $this;
    }
    
    public function execute($params = []) {
        // Mock execution
        return true;
    }
    
    private function filterApartments() {
        $apartments = $this->mockData['apartments'];
        
        // Parse SQL query for is_featured and is_available
        if (stripos($this->lastQuery, 'is_featured = 1') !== false || 
            stripos($this->lastQuery, 'is_featured=1') !== false) {
            $apartments = array_filter($apartments, function($apt) {
                return $apt['is_featured'] == 1;
            });
        }
        
        if (stripos($this->lastQuery, 'is_available = 1') !== false || 
            stripos($this->lastQuery, 'is_available=1') !== false) {
            $apartments = array_filter($apartments, function($apt) {
                return $apt['is_available'] == 1;
            });
        }
        
        // Apply filters based on bound parameters
        if (isset($this->boundParams[':type'])) {
            $apartments = array_filter($apartments, function($apt) {
                return $apt['type'] === $this->boundParams[':type'];
            });
        }
        
        if (isset($this->boundParams[':min_price'])) {
            $apartments = array_filter($apartments, function($apt) {
                return $apt['price_per_night'] >= $this->boundParams[':min_price'];
            });
        }
        
        if (isset($this->boundParams[':max_price'])) {
            $apartments = array_filter($apartments, function($apt) {
                return $apt['price_per_night'] <= $this->boundParams[':max_price'];
            });
        }
        
        if (isset($this->boundParams[':bedrooms'])) {
            $apartments = array_filter($apartments, function($apt) {
                return $apt['bedrooms'] >= $this->boundParams[':bedrooms'];
            });
        }
        
        return array_values($apartments); // Re-index array
    }
    
    public function fetchAll() {
        // Check if this is a COUNT query
        if (stripos($this->lastQuery, 'COUNT(*)') !== false) {
            // For COUNT queries, don't return apartments
            return [];
        }
        
        // Apply filters and return apartments
        return $this->filterApartments();
    }
    
    public function fetch() {
        // Check if this is a COUNT query
        if (stripos($this->lastQuery, 'COUNT(*)') !== false) {
            $filtered = $this->filterApartments();
            return ['total' => count($filtered)];
        }
        
        $data = $this->filterApartments();
        return !empty($data) ? $data[0] : null;
    }
    
    // ===== TENANT PORTAL METHODS =====
    public function getTenantByEmail($email) {
        foreach ($this->mockData['tenants'] as $tenant) {
            if ($tenant['email'] === $email) return $tenant;
        }
        return null;
    }
    
    public function getTenantById($id) {
        foreach ($this->mockData['tenants'] as $tenant) {
            if ($tenant['id'] == $id) return $tenant;
        }
        return null;
    }
    
    public function getAllTenants() { return $this->mockData['tenants']; }
    
    public function addTenant($data) {
        $id = count($this->mockData['tenants']) + 1;
        $newTenant = array_merge(['id' => $id, 'created_at' => date('Y-m-d H:i:s')], $data);
        $this->mockData['tenants'][] = $newTenant;
        $this->saveToSession();
        return $id;
    }
    
    public function updateTenant($id, $data) {
        foreach ($this->mockData['tenants'] as &$tenant) {
            if ($tenant['id'] == $id) {
                foreach ($data as $key => $value) {
                    $tenant[$key] = $value;
                }
                $this->saveToSession();
                return true;
            }
        }
        return false;
    }

    public function adjustTenantBalance($id, $amount, $type) {
        foreach ($this->mockData['tenants'] as &$tenant) {
            if ($tenant['id'] == $id) {
                if ($type === 'add') {
                    $tenant['balance'] += $amount;
                } else {
                    $tenant['balance'] -= $amount;
                }
                
                // Record adjustment in payments table
                $this->addPayment([
                    'tenant_id' => $id,
                    'amount' => ($type === 'subtract' ? -$amount : $amount),
                    'payment_date' => date('Y-m-d'),
                    'payment_method' => 'Adjustment',
                    'reference_number' => 'ADJ-' . time(),
                    'status' => 'completed',
                    'notes' => 'Manual balance adjustment'
                ]);
                
                $this->saveToSession();
                return true;
            }
        }
        return false;
    }
    
    public function getAdminByEmail($email) {
        foreach ($this->mockData['admins'] as $admin) {
            if ($admin['email'] === $email) return $admin;
        }
        return null;
    }
    
    public function getPaymentsByTenant($tenantId, $limit = null) {
        $payments = array_filter($this->mockData['payments'], fn($p) => $p['tenant_id'] == $tenantId);
        usort($payments, fn($a,$b) => strtotime($b['payment_date']) - strtotime($a['payment_date']));
        return $limit ? array_slice($payments, 0, $limit) : $payments;
    }
    
    public function getAllPayments() { return $this->mockData['payments']; }
    
    public function addPayment($data) {
        $id = count($this->mockData['payments']) + 1;
        $newPayment = array_merge(['id' => $id, 'created_at' => date('Y-m-d H:i:s')], $data);
        $this->mockData['payments'][] = $newPayment;
        
        // Update tenant balance
        foreach ($this->mockData['tenants'] as &$tenant) {
            if ($tenant['id'] == $data['tenant_id']) {
                $tenant['balance'] += $data['amount'];
                break;
            }
        }
        $this->saveToSession();
        return $id;
    }
    
    public function updatePayment($id, $data) {
        foreach ($this->mockData['payments'] as &$payment) {
            if ($payment['id'] == $id) {
                foreach ($data as $key => $value) {
                    $payment[$key] = $value;
                }
                $this->saveToSession();
                return true;
            }
        }
        return false;
    }
    
    public function getCommunications($limit = null, $category = null) {
        $comms = $this->mockData['communications'];
        if ($category) $comms = array_filter($comms, fn($c) => $c['category'] === $category);
        usort($comms, fn($a,$b) => strtotime($b['created_at']) - strtotime($a['created_at']));
        return $limit ? array_slice($comms, 0, $limit) : $comms;
    }
    
    public function addCommunication($data) {
        $id = count($this->mockData['communications']) + 1;
        $newComm = array_merge(['id' => $id, 'created_at' => date('Y-m-d H:i:s')], $data);
        $this->mockData['communications'][] = $newComm;
        $this->saveToSession();
        return $id;
    }
    
    public function deleteCommunication($id) {
        foreach ($this->mockData['communications'] as $key => $comm) {
            if ($comm['id'] == $id) {
                unset($this->mockData['communications'][$key]);
                $this->saveToSession();
                return true;
            }
        }
        return false;
    }
    
    public function getMaintenanceRequestsByTenant($tenantId) {
        $requests = array_filter($this->mockData['maintenance_requests'], fn($r) => $r['tenant_id'] == $tenantId);
        usort($requests, fn($a,$b) => strtotime($b['created_at']) - strtotime($a['created_at']));
        return $requests;
    }
    
    public function getAllMaintenanceRequests() {
        $requests = $this->mockData['maintenance_requests'];
        usort($requests, fn($a,$b) => strtotime($b['created_at']) - strtotime($a['created_at']));
        return $requests;
    }
    
    public function getMaintenanceRequestById($id) {
        foreach ($this->mockData['maintenance_requests'] as $request) {
            if ($request['id'] == $id) return $request;
        }
        return null;
    }
    
    public function addMaintenanceRequest($data) {
        $id = count($this->mockData['maintenance_requests']) + 1;
        $newRequest = array_merge(['id' => $id, 'created_at' => date('Y-m-d H:i:s'), 'resolved_at' => null, 'admin_notes' => ''], $data);
        $this->mockData['maintenance_requests'][] = $newRequest;
        $this->saveToSession();
        return $id;
    }
    
    public function updateMaintenanceRequest($id, $data) {
        foreach ($this->mockData['maintenance_requests'] as &$request) {
            if ($request['id'] == $id) {
                foreach ($data as $key => $value) {
                    $request[$key] = $value;
                }
                $this->saveToSession();
                return true;
            }
        }
        return false;
    }
    
    // Document methods
    public function getDocumentsByTenant($tenantId) {
        $docs = array_filter($this->mockData['documents'], fn($d) => $d['tenant_id'] == $tenantId);
        usort($docs, fn($a,$b) => strtotime($b['created_at']) - strtotime($a['created_at']));
        return $docs;
    }
    
    public function addDocument($data) {
        $id = count($this->mockData['documents']) + 1;
        $newDoc = array_merge(['id' => $id, 'created_at' => date('Y-m-d H:i:s')], $data);
        $this->mockData['documents'][] = $newDoc;
        $this->saveToSession();
        return $id;
    }
}
