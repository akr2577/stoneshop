<?php
/**
 * Stone Model
 * Handles all database operations for stones
 */

require_once __DIR__ . '/../config/database.php';

class Stone {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Add a new stone to inventory
     */
    public function addStone($data) {
        try {
            $sql = "INSERT INTO stones (
                stone_code, stone_name, cost_price, selling_price, 
                image_filename, origin_info, metaphysical_info, chakra_info
            ) VALUES (
                :stone_code, :stone_name, :cost_price, :selling_price,
                :image_filename, :origin_info, :metaphysical_info, :chakra_info
            )";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':stone_code' => $data['stone_code'],
                ':stone_name' => $data['stone_name'],
                ':cost_price' => $data['cost_price'],
                ':selling_price' => $data['selling_price'],
                ':image_filename' => $data['image_filename'],
                ':origin_info' => $data['origin_info'],
                ':metaphysical_info' => $data['metaphysical_info'],
                ':chakra_info' => $data['chakra_info']
            ]);
        } catch (PDOException $e) {
            error_log("Error adding stone: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get stone by code
     */
    public function getStoneByCode($stoneCode) {
        try {
            $sql = "SELECT * FROM stones WHERE stone_code = :stone_code";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':stone_code' => $stoneCode]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error fetching stone: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if stone code exists
     */
    public function stoneCodeExists($stoneCode) {
        try {
            $sql = "SELECT COUNT(*) FROM stones WHERE stone_code = :stone_code";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':stone_code' => $stoneCode]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error checking stone code: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mark stone as sold
     */
    public function markAsSold($stoneCode) {
        try {
            $this->db->beginTransaction();
            
            // Get stone details
            $stone = $this->getStoneByCode($stoneCode);
            if (!$stone) {
                throw new Exception("Stone not found");
            }
            
            if ($stone['sale_status'] === 'Sold') {
                throw new Exception("Stone is already marked as sold");
            }
            
            // Update stone status
            $sql = "UPDATE stones 
                    SET sale_status = 'Sold', sold_at = NOW() 
                    WHERE stone_code = :stone_code";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':stone_code' => $stoneCode]);
            
            // Add to sales transactions
            $profit = $stone['selling_price'] - $stone['cost_price'];
            $sql = "INSERT INTO sales_transactions 
                    (stone_id, stone_code, stone_name, cost_price, selling_price, profit) 
                    VALUES (:stone_id, :stone_code, :stone_name, :cost_price, :selling_price, :profit)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':stone_id' => $stone['id'],
                ':stone_code' => $stone['stone_code'],
                ':stone_name' => $stone['stone_name'],
                ':cost_price' => $stone['cost_price'],
                ':selling_price' => $stone['selling_price'],
                ':profit' => $profit
            ]);
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Error marking stone as sold: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mark stone as not sold (undo sale)
     */
    public function markAsNotSold($stoneCode) {
        try {
            $this->db->beginTransaction();
            
            // Update stone status
            $sql = "UPDATE stones 
                    SET sale_status = 'Not Sold', sold_at = NULL 
                    WHERE stone_code = :stone_code";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':stone_code' => $stoneCode]);
            
            // Remove from sales transactions
            $sql = "DELETE FROM sales_transactions WHERE stone_code = :stone_code";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':stone_code' => $stoneCode]);
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Error marking stone as not sold: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all stones with optional filter
     */
    public function getAllStones($saleStatus = null, $limit = 1000) {
        try {
            $sql = "SELECT * FROM stones";
            $params = [];
            
            if ($saleStatus !== null) {
                $sql .= " WHERE sale_status = :sale_status";
                $params[':sale_status'] = $saleStatus;
            }
            
            $sql .= " ORDER BY created_at DESC LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            
            if ($saleStatus !== null) {
                $stmt->bindValue(':sale_status', $saleStatus, PDO::PARAM_STR);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error fetching stones: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get inventory summary
     */
    public function getInventorySummary() {
        try {
            $sql = "SELECT * FROM v_inventory_summary";
            $stmt = $this->db->query($sql);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error fetching inventory summary: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get sales statistics
     */
    public function getSalesStatistics() {
        try {
            $sql = "SELECT * FROM v_sales_statistics";
            $stmt = $this->db->query($sql);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error fetching sales statistics: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get recent sales
     */
    public function getRecentSales($limit = 10) {
        try {
            $sql = "SELECT * FROM sales_transactions 
                    ORDER BY sale_date DESC 
                    LIMIT :limit";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error fetching recent sales: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get total stone count
     */
    public function getTotalCount() {
        try {
            $sql = "SELECT COUNT(*) FROM stones";
            $stmt = $this->db->query($sql);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error counting stones: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Update stone information
     */
    public function updateStone($stoneCode, $data) {
        try {
            $sql = "UPDATE stones SET 
                    stone_name = :stone_name,
                    cost_price = :cost_price,
                    selling_price = :selling_price,
                    origin_info = :origin_info,
                    metaphysical_info = :metaphysical_info,
                    chakra_info = :chakra_info
                    WHERE stone_code = :stone_code";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':stone_code' => $stoneCode,
                ':stone_name' => $data['stone_name'],
                ':cost_price' => $data['cost_price'],
                ':selling_price' => $data['selling_price'],
                ':origin_info' => $data['origin_info'],
                ':metaphysical_info' => $data['metaphysical_info'],
                ':chakra_info' => $data['chakra_info']
            ]);
        } catch (PDOException $e) {
            error_log("Error updating stone: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete stone
     */
    public function deleteStone($stoneCode) {
        try {
            $sql = "DELETE FROM stones WHERE stone_code = :stone_code";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':stone_code' => $stoneCode]);
        } catch (PDOException $e) {
            error_log("Error deleting stone: " . $e->getMessage());
            return false;
        }
    }
}
