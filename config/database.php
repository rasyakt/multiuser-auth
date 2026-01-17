<?php
    class Database {
        private $host = 'localhost';
        private $db_name = 'multiuser_auth';
        private $username = 'root';
        private $password = '';
        private $conn;

        public function getConnection() {
            $this->conn = null;

            try {
                $this->conn = new PDO(
                    "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                    $this->username,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
                    ]
                );
            } catch (PDOException $e) {
                error_log("Connection error: " . $e->getMessage());
                die("Database connection failed. Please contact administrator.");
            }

            return $this->conn;
        }
    }