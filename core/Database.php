<?php
class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        // تحويل أخطاء MySQL إلى استثناءات (Exceptions)
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $this->conn->set_charset("utf8mb4");
        } catch (Exception $e) {
            // رسالة خطأ آمنة لا تكشف بيانات الاتصال
            throw new RuntimeException("Database connection failed. Please contact the administrator.");
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function query(string $sql, string $types = "", array $params = []) {
        $stmt = $this->conn->prepare($sql);
        
        if ($types && $params) {
            // استخدام Spread Operator لربط المعاملات ديناميكياً
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        
        // إذا كان الاستعلام SELECT، أرجع النتيجة، وإلا أرجع true/false
        if (stripos(trim($sql), 'SELECT') === 0) {
            return $stmt->get_result();
        }
        return true;
    }

    public function lastInsertId() {
        return $this->conn->insert_id;
    }
}