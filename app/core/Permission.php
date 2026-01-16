<?php
class Permission extends Model
{
    protected $table = 'tbl_permission';

    public function getPermissionsByGroup($groupId)
    {
        $sql = "SELECT p.* FROM tbl_permission_role pr 
                JOIN tbl_permission p ON pr.permission_id = p.id 
                WHERE pr.role_id = ?";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $groupId);
        $stmt->execute();
        $result = $stmt->get_result();

        $permissions = [];
        while ($row = $result->fetch_assoc()) {
            $permissions[$row['name']] = $row;
        }

        return $permissions;
    }

    public function assignPermissionToGroup($groupId, $permissionId)
    {
        // ตรวจสอบว่ามีอยู่แล้วหรือไม่
        $sql = "SELECT id FROM tbl_permission_role WHERE permission_id = ? AND role_id = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("ii", $permissionId, $groupId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            return true; // มีอยู่แล้ว
        }

        // เพิ่มใหม่
        $sql = "INSERT INTO tbl_permission_role (permission_id, role_id) VALUES (?, ?)";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("ii", $permissionId, $groupId);
        return $stmt->execute();
    }

    public function removePermissionFromGroup($groupId, $permissionId)
    {
        $sql = "DELETE FROM tbl_permission_role WHERE permission_id = ? AND role_id = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("ii", $permissionId, $groupId);
        return $stmt->execute();
    }

    public function removeAllPermissionsFromGroup($groupId)
    {
        $sql = "DELETE FROM tbl_permission_role WHERE role_id = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $groupId);
        return $stmt->execute();
    }

    public function getGroupPermissions($groupId)
    {
        $sql = "SELECT p.* FROM tbl_permission_role pr 
                JOIN tbl_permission p ON pr.permission_id = p.id 
                WHERE pr.role_id = ? 
                ORDER BY p.display_name";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $groupId);
        $stmt->execute();
        $result = $stmt->get_result();

        $permissions = [];
        while ($row = $result->fetch_assoc()) {
            $permissions[] = $row;
        }

        return $permissions;
    }

    public function getAllPermissions()
    {
        $sql = "SELECT * FROM tbl_permission ORDER BY display_name";
        $result = $this->db->query($sql);

        $permissions = [];
        while ($row = $result->fetch_assoc()) {
            $permissions[] = $row;
        }

        return $permissions;
    }

    public function getPermissionsByCategory()
    {
        $permissions = $this->getAllPermissions();
        $categories = [];

        foreach ($permissions as $permission) {
            $parts = explode('_', $permission['name']);
            $category = $parts[0] ?? 'other';

            if (!isset($categories[$category])) {
                $categories[$category] = [];
            }

            $categories[$category][] = $permission;
        }

        return $categories;
    }

    public function checkPermission($userId, $permissionName)
    {
        // ดึงข้อมูลผู้ใช้
        $userModel = new User();
        $user = $userModel->find($userId);

        if (!$user) {
            return false;
        }

        // Administrator มีสิทธิ์ทั้งหมด
        if ($user['group_id'] == 9) {
            return true;
        }

        // ตรวจสอบสิทธิ์จากกลุ่ม
        $permissions = $this->getPermissionsByGroup($user['group_id']);
        return isset($permissions[$permissionName]);
    }

    public function syncPermissions($groupId, $permissionIds)
    {
        // ลบสิทธิ์เดิมทั้งหมด
        $this->removeAllPermissionsFromGroup($groupId);

        // เพิ่มสิทธิ์ใหม่
        $success = true;
        foreach ($permissionIds as $permissionId) {
            if (!$this->assignPermissionToGroup($groupId, $permissionId)) {
                $success = false;
            }
        }

        return $success;
    }

    public function countGroupPermissions($groupId)
    {
        $sql = "SELECT COUNT(*) as count FROM tbl_permission_role WHERE group_id = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $groupId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'];
    }
}
