<?php
class UserController extends BaseController
{
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        Session::requireLogin();
        $this->initModels();
    }

    protected function initModels()
    {
        $this->loadModel('User');
        $this->userModel = new User();
    }

    public function index()
    {
        // ตรวจสอบสิทธิ์ user_read
        if (Session::get('group_id') != 1) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }

        // ดึงข้อมูลผู้ใช้ทั้งหมด
        $users = $this->userModel->all();

        $data = [
            'title' => 'จัดการผู้ใช้',
            'users' => $users,
            'active_menu' => 'users',
            'active_submenu' => 'list'
        ];

        $this->view('users/index', $data);
    }

    public function create()
    {
        // ตรวจสอบสิทธิ์ user_create
        AuthMiddleware::check('user_create');

        // เพิ่มโมเดล Group
        require_once APP_PATH . '/models/Group.php';
        $groupModel = new Group();
        $groups = $groupModel->all();

        $data = [
            'title' => 'เพิ่มผู้ใช้ใหม่',
            'groups' => $groups
        ];

        $this->view('users/create', $data);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/users');
            return;
        }

        $data = [
            'username' => trim($_POST['username'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
            'fullname' => trim($_POST['fullname'] ?? ''),
            'group_id' => (int)$_POST['group_id'] ?? 11,
            'status' => isset($_POST['status']) ? 1 : 0
        ];

        $userId = $this->userModel->insert($data);

        if ($userId) {
            // บันทึกกิจกรรม
            $this->userModel->logActivity(
                Session::get('user_id'),
                'user_create',
                'Created new user: ' . $data['username']
            );

            $_SESSION['success'] = 'เพิ่มผู้ใช้สำเร็จ';
        } else {
            $_SESSION['error'] = 'เพิ่มผู้ใช้ไม่สำเร็จ';
        }

        $this->redirect('/users');
    }

    // ใน UserController.php
    public function edit($id)
    {
        // ตรวจสอบสิทธิ์
        $currentUserId = Session::get('user_id');
        $currentUserGroupId = Session::get('group_id');

        // ถ้าไม่ใช่ admin และไม่ใช่เจ้าของบัญชี
        if ($currentUserGroupId != 1 && $currentUserId != $id) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์แก้ไขข้อมูลผู้ใช้นี้';
            $this->redirect('/users');
            return;
        }

        // Load Group model
        $this->loadModel('Group');
        $groupModel = new Group();

        $user = $this->userModel->find($id);
        $groups = $groupModel->all();

        if (!$user) {
            $_SESSION['error'] = 'ไม่พบผู้ใช้';
            $this->redirect('/users');
            return;
        }

        $data = [
            'title' => 'แก้ไขผู้ใช้',
            'user' => $user,
            'groups' => $groups,
            'active_menu' => 'users'
        ];

        $this->view('users/edit', $data);
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/users');
            return;
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            $_SESSION['error'] = 'ไม่พบผู้ใช้';
            $this->redirect('/users');
            return;
        }

        // รับข้อมูลจาก form
        $data = [
            'username' => trim($_POST['username'] ?? $user['username']),
            'fullname' => trim($_POST['fullname'] ?? $user['fullname']),
            'email' => trim($_POST['email'] ?? $user['email']),
            'group_id' => (int)($_POST['group_id'] ?? $user['group_id']),
            'status' => isset($_POST['status']) ? 1 : 0
        ];

        // ตรวจสอบข้อมูล
        if (empty($data['username']) || empty($data['fullname']) || empty($data['email'])) {
            $_SESSION['error'] = 'กรุณากรอกข้อมูลให้ครบถ้วน';
            $this->redirect("/users/edit/{$id}");
            return;
        }

        // ตรวจสอบว่าชื่อผู้ใช้ซ้ำหรือไม่ (ยกเว้นตัวเอง)
        $existing = $this->userModel->where(['username' => $data['username']]);
        if (!empty($existing) && $existing[0]['id'] != $id) {
            $_SESSION['error'] = 'ชื่อผู้ใช้นี้มีอยู่แล้ว';
            $this->redirect("/users/edit/{$id}");
            return;
        }

        // ตรวจสอบว่าอีเมลซ้ำหรือไม่ (ยกเว้นตัวเอง)
        $existingEmail = $this->userModel->where(['email' => $data['email']]);
        if (!empty($existingEmail) && $existingEmail[0]['id'] != $id) {
            $_SESSION['error'] = 'อีเมลนี้มีอยู่แล้ว';
            $this->redirect("/users/edit/{$id}");
            return;
        }

        // ถ้ามีการเปลี่ยนรหัสผ่าน
        if (!empty($_POST['password'])) {
            $password = trim($_POST['password']);
            $confirm_password = trim($_POST['confirm_password'] ?? '');

            if ($password !== $confirm_password) {
                $_SESSION['error'] = 'รหัสผ่านไม่ตรงกัน';
                $this->redirect("/users/edit/{$id}");
                return;
            }

            if (strlen($password) < 6) {
                $_SESSION['error'] = 'รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร';
                $this->redirect("/users/edit/{$id}");
                return;
            }

            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // อัปเดตข้อมูล
        $result = $this->userModel->update($id, $data);

        if ($result) {
            // บันทึกกิจกรรม
            $this->userModel->logActivity(
                Session::get('user_id'),
                'user_update',
                'Updated user: ' . $user['username']
            );

            $_SESSION['success'] = 'อัปเดตข้อมูลสำเร็จ';
        } else {
            $_SESSION['error'] = 'อัปเดตข้อมูลไม่สำเร็จ';
        }

        $this->redirect('/users');
    }

    public function delete($id)
    {
        // ตรวจสอบว่าไม่ลบตัวเอง
        if ($id == Session::get('user_id')) {
            $_SESSION['error'] = 'ไม่สามารถลบบัญชีตัวเองได้';
            $this->redirect('/users');
            return;
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            $_SESSION['error'] = 'ไม่พบผู้ใช้';
            $this->redirect('/users');
            return;
        }

        // ลบผู้ใช้
        $result = $this->userModel->delete($id);

        if ($result) {
            // บันทึกกิจกรรม
            $this->userModel->logActivity(
                Session::get('user_id'),
                'user_delete',
                'Deleted user: ' . $user['username']
            );

            $_SESSION['success'] = 'ลบผู้ใช้สำเร็จ';
        } else {
            $_SESSION['error'] = 'ลบผู้ใช้ไม่สำเร็จ';
        }

        $this->redirect('/users');
    }
}
