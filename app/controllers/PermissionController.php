<?php
class PermissionController extends BaseController
{
    private $permissionModel;
    private $groupModel;

    public function __construct()
    {
        Session::start();
        Session::requireLogin();

        // ตรวจสอบสิทธิ์
        if (Session::get('group_id') != 1) { // ใช้ 1 แทน 9
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }

        $this->permissionModel = new Permission();
        $this->groupModel = new Group();
    }

    protected function initModels()
    {
        $this->loadModel('Permission');
        $this->loadModel('Group');
        $this->loadModel('User');

        $this->permissionModel = new Permission();
        $this->groupModel = new Group();
    }

    public function index()
    {
        // ดึงข้อมูลกลุ่มทั้งหมด
        $groups = $this->groupModel->all();

        // ดึงข้อมูลสิทธิ์ทั้งหมดจัดกลุ่มตามหมวดหมู่
        $permissionsByCategory = $this->permissionModel->getPermissionsByCategory();

        // ดึงข้อมูลจำนวนสมาชิกและสิทธิ์สำหรับแต่ละกลุ่ม
        $userModel = new User();
        $groupDetails = [];

        foreach ($groups as $group) {
            // จำนวนสมาชิก
            $memberCount = count($userModel->where(['group_id' => $group['id']]));

            // จำนวนสิทธิ์
            $permissionCount = count($this->permissionModel->getGroupPermissions($group['id']));

            $groupDetails[] = [
                'id' => $group['id'],
                'name' => $group['name'],
                'description' => $group['description'],
                'member_count' => $memberCount,
                'permission_count' => $permissionCount
            ];
        }

        $data = [
            'title' => 'จัดการสิทธิ์การใช้งาน',
            'groups' => $groupDetails, // ส่งข้อมูลที่คำนวณแล้ว
            'permissionsByCategory' => $permissionsByCategory
        ];

        $this->view('permissions/index', $data);
    }

    public function groupPermissions($groupId)
    {
        $group = $this->groupModel->find($groupId);

        if (!$group) {
            $_SESSION['error'] = 'ไม่พบกลุ่มที่ต้องการ';
            $this->redirect('/permissions');
            return;
        }

        // ดึงสิทธิ์ทั้งหมด
        $allPermissions = $this->permissionModel->getAllPermissions();

        // ดึงสิทธิ์ที่กลุ่มนี้มีอยู่
        $groupPermissions = $this->permissionModel->getGroupPermissions($groupId);
        $groupPermissionIds = array_column($groupPermissions, 'id');

        $data = [
            'title' => 'จัดการสิทธิ์สำหรับกลุ่ม: ' . $group['name'],
            'group' => $group,
            'allPermissions' => $allPermissions,
            'groupPermissionIds' => $groupPermissionIds
        ];

        $this->view('permissions/group', $data);
    }

    public function updateGroupPermissions($groupId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/permissions');
            return;
        }

        $group = $this->groupModel->find($groupId);
        if (!$group) {
            $_SESSION['error'] = 'ไม่พบกลุ่มที่ต้องการ';
            $this->redirect('/permissions');
            return;
        }

        // ตรวจสอบว่าไม่ใช่กลุ่ม Administrator
        if ($groupId == 9) {
            $_SESSION['error'] = 'ไม่สามารถเปลี่ยนแปลงสิทธิ์ของกลุ่ม Administrator';
            $this->redirect('/permissions');
            return;
        }

        // รับ permission_ids จาก form
        $permissionIds = $_POST['permission_ids'] ?? [];

        // sync permissions
        $result = $this->permissionModel->syncPermissions($groupId, $permissionIds);

        if ($result) {
            // บันทึกกิจกรรม
            $userModel = new User();
            $userModel->logActivity(
                Session::get('user_id'),
                'permission_update',
                'Updated permissions for group: ' . $group['name']
            );

            $_SESSION['success'] = 'อัปเดตสิทธิ์สำเร็จ';
        } else {
            $_SESSION['error'] = 'อัปเดตสิทธิ์ไม่สำเร็จ';
        }

        $this->redirect("/permissions/group/{$groupId}");
    }

    public function manage()
    {
        // ดึงสิทธิ์ทั้งหมด
        $permissions = $this->permissionModel->getAllPermissions();

        $data = [
            'title' => 'จัดการสิทธิ์ในระบบ',
            'permissions' => $permissions
        ];

        $this->view('permissions/manage', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'เพิ่มสิทธิ์ใหม่'
        ];

        $this->view('permissions/create', $data);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/permissions/manage');
            return;
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'display_name' => trim($_POST['display_name'] ?? ''),
            'operation' => trim($_POST['operation'] ?? '')
        ];

        // ตรวจสอบข้อมูล
        if (empty($data['name']) || empty($data['display_name'])) {
            $_SESSION['error'] = 'กรุณากรอกข้อมูลให้ครบถ้วน';
            $this->redirect('/permissions/create');
            return;
        }

        // ตรวจสอบว่าชื่อสิทธิ์ซ้ำหรือไม่
        $existing = $this->permissionModel->where(['name' => $data['name']]);
        if (!empty($existing)) {
            $_SESSION['error'] = 'ชื่อสิทธิ์นี้มีอยู่แล้ว';
            $this->redirect('/permissions/create');
            return;
        }

        $permissionId = $this->permissionModel->insert($data);

        if ($permissionId) {
            // บันทึกกิจกรรม
            $userModel = new User();
            $userModel->logActivity(
                Session::get('user_id'),
                'permission_create',
                'Created new permission: ' . $data['name']
            );

            $_SESSION['success'] = 'เพิ่มสิทธิ์สำเร็จ';
            $this->redirect('/permissions/manage');
        } else {
            $_SESSION['error'] = 'เพิ่มสิทธิ์ไม่สำเร็จ';
            $this->redirect('/permissions/create');
        }
    }

    public function edit($id)
    {
        $permission = $this->permissionModel->find($id);

        if (!$permission) {
            $_SESSION['error'] = 'ไม่พบสิทธิ์ที่ต้องการแก้ไข';
            $this->redirect('/permissions/manage');
            return;
        }

        $data = [
            'title' => 'แก้ไขสิทธิ์',
            'permission' => $permission
        ];

        $this->view('permissions/edit', $data);
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/permissions/manage');
            return;
        }

        $permission = $this->permissionModel->find($id);
        if (!$permission) {
            $_SESSION['error'] = 'ไม่พบสิทธิ์ที่ต้องการแก้ไข';
            $this->redirect('/permissions/manage');
            return;
        }

        $data = [
            'display_name' => trim($_POST['display_name'] ?? ''),
            'operation' => trim($_POST['operation'] ?? '')
        ];

        // ตรวจสอบข้อมูล
        if (empty($data['display_name'])) {
            $_SESSION['error'] = 'กรุณากรอกชื่อแสดงผล';
            $this->redirect("/permissions/edit/{$id}");
            return;
        }

        $result = $this->permissionModel->update($id, $data);

        if ($result) {
            // บันทึกกิจกรรม
            $userModel = new User();
            $userModel->logActivity(
                Session::get('user_id'),
                'permission_update',
                'Updated permission: ' . $permission['name']
            );

            $_SESSION['success'] = 'อัปเดตสิทธิ์สำเร็จ';
        } else {
            $_SESSION['error'] = 'อัปเดตสิทธิ์ไม่สำเร็จ';
        }

        $this->redirect('/permissions/manage');
    }

    public function delete($id)
    {
        $permission = $this->permissionModel->find($id);

        if (!$permission) {
            $_SESSION['error'] = 'ไม่พบสิทธิ์ที่ต้องการลบ';
            $this->redirect('/permissions/manage');
            return;
        }

        // ตรวจสอบว่ามีกลุ่มใช้สิทธิ์นี้อยู่หรือไม่
        $sql = "SELECT COUNT(*) as count FROM tbl_permission_role WHERE permission_id = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row['count'] > 0) {
            $_SESSION['error'] = 'ไม่สามารถลบสิทธิ์นี้ได้ เนื่องจากมีกลุ่มกำลังใช้งานอยู่';
            $this->redirect('/permissions/manage');
            return;
        }

        $result = $this->permissionModel->delete($id);

        if ($result) {
            // บันทึกกิจกรรม
            $userModel = new User();
            $userModel->logActivity(
                Session::get('user_id'),
                'permission_delete',
                'Deleted permission: ' . $permission['name']
            );

            $_SESSION['success'] = 'ลบสิทธิ์สำเร็จ';
        } else {
            $_SESSION['error'] = 'ลบสิทธิ์ไม่สำเร็จ';
        }

        $this->redirect('/permissions/manage');
    }
}
