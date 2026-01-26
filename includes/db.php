<?php
/**
 * Database Class - Singleton Pattern with PDO
 * Secure database operations with prepared statements
 */

class Database {
    private static $instance = null;
    private $connection;
    private $stmt;
    
    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            throw new Exception("Database connection failed");
        }
    }
    
    /**
     * Get singleton instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Get PDO connection
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Prepare SQL statement
     */
    public function prepare($sql) {
        $this->stmt = $this->connection->prepare($sql);
        return $this;
    }
    
    /**
     * Bind values to prepared statement
     */
    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        
        $this->stmt->bindValue($param, $value, $type);
        return $this;
    }
    
    /**
     * Execute prepared statement
     */
    public function execute() {
        try {
            return $this->stmt->execute();
        } catch (PDOException $e) {
            error_log("Query Execution Error: " . $e->getMessage());
            throw new Exception("Query execution failed");
        }
    }
    
    /**
     * Fetch single row
     */
    public function fetch() {
        $this->execute();
        return $this->stmt->fetch();
    }
    
    /**
     * Fetch all rows
     */
    public function fetchAll() {
        $this->execute();
        return $this->stmt->fetchAll();
    }
    
    /**
     * Get row count
     */
    public function rowCount() {
        return $this->stmt->rowCount();
    }
    
    /**
     * Get last insert ID
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
    
    /**
     * Begin transaction
     */
    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }
    
    /**
     * Commit transaction
     */
    public function commit() {
        return $this->connection->commit();
    }
    
    /**
     * Rollback transaction
     */
    public function rollback() {
        return $this->connection->rollBack();
    }
    
    /**
     * Direct query execution (use sparingly, prefer prepared statements)
     */
    public function query($sql) {
        return $this->connection->query($sql);
    }
    
    /**
     * SELECT helper with WHERE conditions
     */
    public function select($table, $columns = '*', $where = [], $orderBy = '', $limit = '') {
        $sql = "SELECT {$columns} FROM {$table}";
        
        if (!empty($where)) {
            $conditions = [];
            foreach ($where as $key => $value) {
                $conditions[] = "{$key} = :{$key}";
            }
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        if (!empty($orderBy)) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if (!empty($limit)) {
            $sql .= " LIMIT {$limit}";
        }
        
        $this->prepare($sql);
        
        foreach ($where as $key => $value) {
            $this->bind(":{$key}", $value);
        }
        
        return $this->fetchAll();
    }
    
    /**
     * INSERT helper
     */
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        
        $this->prepare($sql);
        
        foreach ($data as $key => $value) {
            $this->bind(":{$key}", $value);
        }
        
        $this->execute();
        return $this->lastInsertId();
    }
    
    /**
     * UPDATE helper
     */
    public function update($table, $data, $where) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "{$key} = :{$key}";
        }
        
        $conditions = [];
        foreach ($where as $key => $value) {
            $conditions[] = "{$key} = :where_{$key}";
        }
        
        $sql = "UPDATE {$table} SET " . implode(', ', $set) . 
               " WHERE " . implode(' AND ', $conditions);
        
        $this->prepare($sql);
        
        foreach ($data as $key => $value) {
            $this->bind(":{$key}", $value);
        }
        
        foreach ($where as $key => $value) {
            $this->bind(":where_{$key}", $value);
        }
        
        $this->execute();
        return $this->rowCount();
    }
    
    /**
     * DELETE helper
     */
    public function delete($table, $where) {
        $conditions = [];
        foreach ($where as $key => $value) {
            $conditions[] = "{$key} = :{$key}";
        }
        
        $sql = "DELETE FROM {$table} WHERE " . implode(' AND ', $conditions);
        
        $this->prepare($sql);
        
        foreach ($where as $key => $value) {
            $this->bind(":{$key}", $value);
        }
        
        $this->execute();
        return $this->rowCount();
    }
    
    /**
     * Check if record exists
     */
    public function exists($table, $where) {
        $conditions = [];
        foreach ($where as $key => $value) {
            $conditions[] = "{$key} = :{$key}";
        }
        
        $sql = "SELECT COUNT(*) as count FROM {$table} WHERE " . implode(' AND ', $conditions);
        
        $this->prepare($sql);
        
        foreach ($where as $key => $value) {
            $this->bind(":{$key}", $value);
        }
        
        $result = $this->fetch();
        return $result['count'] > 0;
    }
    
    /**
     * Prevent cloning
     */
    private function __clone() {}
    
    /**
     * Prevent unserialization
     */
    /**
     * Prevent unserialization
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }

    // ===== TENANT PORTAL METHODS =====
    public function getTenantByEmail($email) {
        $this->prepare("SELECT * FROM tenants WHERE email = :email");
        $this->bind(":email", $email);
        return $this->fetch();
    }
    
    public function getTenantById($id) {
        $this->prepare("SELECT * FROM tenants WHERE id = :id");
        $this->bind(":id", $id);
        return $this->fetch();
    }
    
    public function getAllTenants() {
        return $this->select("tenants", "*", [], "last_name, first_name");
    }
    
    public function addTenant($data) {
        return $this->insert("tenants", $data);
    }
    
    public function updateTenant($id, $data) {
        return $this->update("tenants", $data, ['id' => $id]);
    }

    public function adjustTenantBalance($id, $amount, $type) {
        $tenant = $this->getTenantById($id);
        if (!$tenant) return false;

        $newBalance = ($type === 'add') ? $tenant['balance'] + $amount : $tenant['balance'] - $amount;
        
        $this->beginTransaction();
        try {
            $this->updateTenant($id, ['balance' => $newBalance]);
            
            // Record adjustment in payments table
            $this->insert("payments", [
                'tenant_id' => $id,
                'amount' => ($type === 'subtract' ? -$amount : $amount),
                'payment_date' => date('Y-m-d'),
                'payment_method' => 'Adjustment',
                'reference_number' => 'ADJ-' . time(),
                'status' => 'completed',
                'notes' => 'Manual balance adjustment'
            ]);
            
            $this->commit();
            return true;
        } catch (Exception $e) {
            $this->rollback();
            throw $e;
        }
    }
    
    public function updatePayment($id, $data) {
        return $this->update("payments", $data, ['id' => $id]);
    }
    
    public function getAdminByEmail($email) {
        $this->prepare("SELECT * FROM admin_users WHERE email = :email");
        $this->bind(":email", $email);
        return $this->fetch();
    }
    
    public function getPaymentsByTenant($tenantId, $limit = null) {
        $sql = "SELECT * FROM payments WHERE tenant_id = :tenant_id ORDER BY payment_date DESC";
        if ($limit) $sql .= " LIMIT " . (int)$limit;
        
        $this->prepare($sql);
        $this->bind(":tenant_id", $tenantId);
        return $this->fetchAll();
    }
    
    public function getAllPayments() {
        return $this->select("payments", "*", [], "payment_date DESC");
    }
    
    public function addPayment($data) {
        $this->beginTransaction();
        try {
            $id = $this->insert("payments", $data);
            
            // Update tenant balance
            $tenant = $this->getTenantById($data['tenant_id']);
            if ($tenant) {
                $newBalance = $tenant['balance'] + $data['amount'];
                $this->updateTenant($data['tenant_id'], ['balance' => $newBalance]);
            }
            
            $this->commit();
            return $id;
        } catch (Exception $e) {
            $this->rollback();
            throw $e;
        }
    }
    
    public function getCommunications($limit = null, $category = null) {
        $sql = "SELECT * FROM communications";
        $where = [];
        if ($category) $where = ['category' => $category];
        
        return $this->select("communications", "*", $where, "created_at DESC", $limit);
    }
    
    public function addCommunication($data) {
        return $this->insert("communications", $data);
    }
    
    public function deleteCommunication($id) {
        return $this->delete("communications", ['id' => $id]);
    }
    
    public function getMaintenanceRequestsByTenant($tenantId) {
        return $this->select("maintenance_requests", "*", ['tenant_id' => $tenantId], "created_at DESC");
    }
    
    public function getAllMaintenanceRequests() {
        return $this->select("maintenance_requests", "*", [], "created_at DESC");
    }
    
    public function getMaintenanceRequestById($id) {
        $this->prepare("SELECT * FROM maintenance_requests WHERE id = :id");
        $this->bind(":id", $id);
        return $this->fetch();
    }
    
    public function addMaintenanceRequest($data) {
        return $this->insert("maintenance_requests", $data);
    }
    
    public function updateMaintenanceRequest($id, $data) {
        return $this->update("maintenance_requests", $data, ['id' => $id]);
    }
    
    public function getDocumentsByTenant($tenantId) {
        return $this->select("documents", "*", ['tenant_id' => $tenantId], "created_at DESC");
    }
    
    public function addDocument($data) {
        return $this->insert("documents", $data);
    }
}
