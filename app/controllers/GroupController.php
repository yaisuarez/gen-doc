<?php
class GroupController extends Controller
{
    private $groupModel;

    public function __construct()
    {
        Session::start();
        Session::requireLogin();
        $this->groupModel = new Group();
    }

    public function index()
    {
        // ตรวจสอบสิทธิ์ (เฉพาะ Admin)
        if (Session::get('group_id') != 1) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }

        // ดึงข้อมูลกลุ่มทั้งหมด
        $groups = $this->groupModel->all();

        // โหลด User model และนับจำนวนสมาชิก
        require_once APP_PATH . '/models/User.php';
        $userModel = new User();

        $groupsWithCount = [];
        foreach ($groups as $group) {
            $group['member_count'] = $userModel->countByGroup($group['id']);
            $groupsWithCount[] = $group;
        }

        $data = [
            'title' => 'จัดการกลุ่ม',
            'groups' => $groupsWithCount
        ];

        $this->view('groups/index', $data);
    }

    public function create()
    {
        // ตรวจสอบสิทธิ์
        if (Session::get('group_id') != 1) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }

        $data = [
            'title' => 'เพิ่มกลุ่มใหม่'
        ];

        $this->view('groups/create', $data);
    }

    public function store()
    {
        // ตรวจสอบสิทธิ์
        if (Session::get('group_id') != 1) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/groups');
            return;
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        // ตรวจสอบข้อมูล
        if (empty($data['name'])) {
            $_SESSION['error'] = 'กรุณากรอกชื่อกลุ่ม';
            $this->redirect('/groups/create');
            return;
        }

        // ตรวจสอบว่าชื่อกลุ่มซ้ำหรือไม่
        $existing = $this->groupModel->where(['name' => $data['name']]);
        if (!empty($existing)) {
            $_SESSION['error'] = 'ชื่อกลุ่มนี้มีอยู่แล้ว';
            $this->redirect('/groups/create');
            return;
        }

        $groupId = $this->groupModel->insert($data);

        if ($groupId) {
            // บันทึกกิจกรรม
            $userModel = new User();
            $userModel->logActivity(
                Session::get('user_id'),
                'group_create',
                'Created new group: ' . $data['name']
            );

            $_SESSION['success'] = 'เพิ่มกลุ่มสำเร็จ';
            $this->redirect('/groups');
        } else {
            $_SESSION['error'] = 'เพิ่มกลุ่มไม่สำเร็จ';
            $this->redirect('/groups/create');
        }
    }

    public function edit($id)
    {
        // ตรวจสอบสิทธิ์
        if (Session::get('group_id') != 1) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }

        $group = $this->groupModel->find($id);

        if (!$group) {
            $_SESSION['error'] = 'ไม่พบกลุ่มที่ต้องการแก้ไข';
            $this->redirect('/groups');
            return;
        }

        // ตรวจสอบว่าไม่ใช่กลุ่มระบบ (9=Admin, 11=User)
        if ($id == 9 || $id == 11) {
            $_SESSION['error'] = 'ไม่สามารถแก้ไขกลุ่มระบบได้';
            $this->redirect('/groups');
            return;
        }

        $data = [
            'title' => 'แก้ไขกลุ่ม',
            'group' => $group,
            'active_menu' => 'groups'
        ];

        $this->view('groups/edit', $data);
    }

    public function update($id)
    {
        // ตรวจสอบสิทธิ์
        if (Session::get('group_id') != 1) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/groups');
            return;
        }

        $group = $this->groupModel->find($id);
        if (!$group) {
            $_SESSION['error'] = 'ไม่พบกลุ่มที่ต้องการแก้ไข';
            $this->redirect('/groups');
            return;
        }

        // ตรวจสอบว่าไม่ใช่กลุ่ม default
        if ($id == 1 || $id == 1) {
            $_SESSION['error'] = 'ไม่สามารถแก้ไขกลุ่มระบบได้';
            $this->redirect('/groups');
            return;
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        // ตรวจสอบข้อมูล
        if (empty($data['name'])) {
            $_SESSION['error'] = 'กรุณากรอกชื่อกลุ่ม';
            $this->redirect("/groups/edit/{$id}");
            return;
        }

        // ตรวจสอบว่าชื่อกลุ่มซ้ำหรือไม่ (ยกเว้นตัวเอง)
        $existing = $this->groupModel->where(['name' => $data['name']]);
        if (!empty($existing) && $existing[0]['id'] != $id) {
            $_SESSION['error'] = 'ชื่อกลุ่มนี้มีอยู่แล้ว';
            $this->redirect("/groups/edit/{$id}");
            return;
        }

        $result = $this->groupModel->update($id, $data);

        if ($result) {
            // บันทึกกิจกรรม
            $userModel = new User();
            $userModel->logActivity(
                Session::get('user_id'),
                'group_update',
                'Updated group: ' . $group['name'] . ' to ' . $data['name']
            );

            $_SESSION['success'] = 'อัปเดตข้อมูลกลุ่มสำเร็จ';
        } else {
            $_SESSION['error'] = 'อัปเดตข้อมูลกลุ่มไม่สำเร็จ';
        }

        $this->redirect('/groups');
    }

    public function delete($id)
    {
        // ตรวจสอบสิทธิ์
        if (Session::get('group_id') != 1) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }

        $group = $this->groupModel->find($id);
        if (!$group) {
            $_SESSION['error'] = 'ไม่พบกลุ่มที่ต้องการลบ';
            $this->redirect('/groups');
            return;
        }

        // ตรวจสอบว่าไม่ใช่กลุ่ม default
        if ($id == 1 || $id == 1) {
            $_SESSION['error'] = 'ไม่สามารถลบกลุ่มระบบได้';
            $this->redirect('/groups');
            return;
        }

        // ตรวจสอบว่ามีผู้ใช้ในกลุ่มนี้หรือไม่
        $userModel = new User();
        $usersInGroup = $userModel->where(['group_id' => $id]);

        if (!empty($usersInGroup)) {
            $_SESSION['error'] = 'ไม่สามารถลบกลุ่มที่มีผู้ใช้อยู่ได้';
            $this->redirect('/groups');
            return;
        }

        $result = $this->groupModel->delete($id);

        if ($result) {
            // บันทึกกิจกรรม
            $userModel->logActivity(
                Session::get('user_id'),
                'group_delete',
                'Deleted group: ' . $group['name']
            );

            $_SESSION['success'] = 'ลบกลุ่มสำเร็จ';
        } else {
            $_SESSION['error'] = 'ลบกลุ่มไม่สำเร็จ';
        }

        $this->redirect('/groups');
    }

    public function viewMembers($id)
    {
        // ตรวจสอบสิทธิ์
        if (Session::get('group_id') != 1) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }

        $group = $this->groupModel->find($id);
        if (!$group) {
            $_SESSION['error'] = 'ไม่พบกลุ่ม';
            $this->redirect('/groups');
            return;
        }

        // ดึงข้อมูลผู้ใช้ในกลุ่ม
        $userModel = new User();
        $users = $userModel->where(['group_id' => $id]);

        $data = [
            'title' => 'สมาชิกกลุ่ม: ' . $group['name'],
            'group' => $group,
            'users' => $users
        ];

        $this->view('groups/members', $data);
    }
}
