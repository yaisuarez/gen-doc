<?php
class ActivityLog extends Model
{
    protected $table = 'tbl_activity_log';

    public function getAllWithUserInfo($limit = 50)
    {
        $sql = "SELECT al.*, u.username, u.fullname, u.email 
                FROM {$this->table} al 
                LEFT JOIN tbl_user u ON al.user_id = u.id 
                ORDER BY al.created_at DESC 
                LIMIT ?";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }

        return $logs;
    }

    public function getByUserId($userId, $limit = 30)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT ?";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("ii", $userId, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }

        return $logs;
    }

    public function getByAction($action, $limit = 30)
    {
        $sql = "SELECT al.*, u.username, u.fullname 
                FROM {$this->table} al 
                LEFT JOIN tbl_user u ON al.user_id = u.id 
                WHERE al.action = ? 
                ORDER BY al.created_at DESC 
                LIMIT ?";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("si", $action, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }

        return $logs;
    }

    public function searchLogs($searchTerm, $limit = 50)
    {
        $searchTerm = "%{$searchTerm}%";
        $sql = "SELECT al.*, u.username, u.fullname, u.email 
                FROM {$this->table} al 
                LEFT JOIN tbl_user u ON al.user_id = u.id 
                WHERE al.action LIKE ? 
                   OR al.details LIKE ? 
                   OR al.ip_address LIKE ? 
                   OR u.username LIKE ? 
                   OR u.fullname LIKE ? 
                ORDER BY al.created_at DESC 
                LIMIT ?";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("sssssi", $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }

        return $logs;
    }

    public function getStats($days = 7)
    {
        // สถิติกิจกรรมย้อนหลังตามจำนวนวัน
        $sql = "SELECT 
                    DATE(created_at) as date,
                    COUNT(*) as total_activities,
                    COUNT(DISTINCT user_id) as unique_users,
                    GROUP_CONCAT(DISTINCT action SEPARATOR ', ') as actions
                FROM {$this->table} 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                GROUP BY DATE(created_at)
                ORDER BY date DESC";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $days);
        $stmt->execute();
        $result = $stmt->get_result();

        $stats = [];
        while ($row = $result->fetch_assoc()) {
            $stats[] = $row;
        }

        return $stats;
    }

    public function getTopActions($limit = 10)
    {
        $sql = "SELECT 
                    action,
                    COUNT(*) as count,
                    COUNT(DISTINCT user_id) as unique_users
                FROM {$this->table} 
                GROUP BY action 
                ORDER BY count DESC 
                LIMIT ?";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $actions = [];
        while ($row = $result->fetch_assoc()) {
            $actions[] = $row;
        }

        return $actions;
    }

    public function getTodayActivityCount()
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE DATE(created_at) = CURDATE()";

        $result = $this->db->query($sql);
        $row = $result->fetch_assoc();

        return $row['count'] ?? 0;
    }

    public function cleanupOldLogs($days = 90)
    {
        $sql = "DELETE FROM {$this->table} 
                WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $days);
        return $stmt->execute();
    }

    public function getActivityCountByUser($userId)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE user_id = ?";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['count'] ?? 0;
    }
}
