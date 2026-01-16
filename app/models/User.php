// app/models/User.php (แก้ไข)
<?php
class User extends Model
{
    protected $table = 'tbl_user';

    public function findByUsername($username)
    {
        return $this->where(['username' => $username])[0] ?? null;
    }

    public function findByEmail($email)
    {
        return $this->where(['email' => $email])[0] ?? null;
    }

    public function verifyPassword($password, $hashedPassword)
    {
        return password_verify($password, $hashedPassword);
    }

    public function updateLastLogin($userId)
    {
        return $this->update($userId, ['last_login' => date('Y-m-d H:i:s')]);
    }

    public function logActivity($userId, $action, $details = null)
    {
        $activityModel = new ActivityLog();
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $data = [
            'user_id' => $userId,
            'action' => $action,
            'details' => $details,
            'ip_address' => $ipAddress
        ];

        return $activityModel->insert($data);
    }

    // ใน app/models/User.php ต้องมี
    public function countByGroup($groupId)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE group_id = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $groupId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] ?? 0;
    }
}
