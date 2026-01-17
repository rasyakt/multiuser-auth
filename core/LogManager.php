<?php
require_once __DIR__ . '/../config/database.php';

class LogManager
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Delete all login logs
     */
    public function deleteAll()
    {
        try {
            $query = "DELETE FROM login_logs";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("LogManager Error (deleteAll): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete a single log by ID
     */
    public function deleteById($id)
    {
        try {
            $query = "DELETE FROM login_logs WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("LogManager Error (deleteById): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete multiple logs by IDs
     */
    public function deleteSelected($ids)
    {
        if (empty($ids))
            return true;

        try {
            // Ensure IDs are integers for security
            $ids = array_map('intval', $ids);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));

            $query = "DELETE FROM login_logs WHERE id IN ($placeholders)";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute($ids);
        } catch (PDOException $e) {
            error_log("LogManager Error (deleteSelected): " . $e->getMessage());
            return false;
        }
    }
}
