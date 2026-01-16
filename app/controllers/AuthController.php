<?php
// ไม่ต้องมี namespace ถ้าไม่ได้ใช้

class AuthController extends BaseController
{
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->initModels();
    }

    protected function initModels()
    {
        $this->loadModel('User');
        $this->userModel = new User();
    }

    public function login()
    {
        // ถ้าเข้าสู่ระบบอยู่แล้ว ให้ไปที่ dashboard
        if (Session::isLoggedIn()) {
            $this->redirect('/dashboard');
            return;
        }

        // ใช้ layout พิเศษสำหรับหน้า login
        $this->viewLogin('auth/login');
    }

    protected function viewLogin($view, $data = [])
    {
        extract($data);

        $viewFile = APP_PATH . "/views/{$view}.php";

        if (file_exists($viewFile)) {
            ob_start();
            require_once $viewFile;
            $content = ob_get_clean();

            require_once APP_PATH . '/views/layouts/auth.php';
        } else {
            die("View not found: {$view}");
        }
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // ตรวจสอบ input
        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
            $this->redirect('/login');
            return;
        }

        // ค้นหาผู้ใช้
        $user = $this->userModel->findByUsername($username);
        if (!$user) {
            // ลองค้นหาด้วยอีเมล
            $user = $this->userModel->findByEmail($username);
        }

        // ตรวจสอบผู้ใช้
        if (!$user) {
            $_SESSION['error'] = 'ชื่อผู้ใช้หรืออีเมลไม่ถูกต้อง';
            $this->redirect('/login');
            return;
        }

        // ตรวจสอบสถานะผู้ใช้
        if ($user['status'] != 1) {
            $_SESSION['error'] = 'บัญชีผู้ใช้นี้ถูกระงับการใช้งาน';
            $this->redirect('/login');
            return;
        }

        // ตรวจสอบรหัสผ่าน
        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            $_SESSION['error'] = 'รหัสผ่านไม่ถูกต้อง';
            $this->redirect('/login');
            return;
        }

        // เข้าสู่ระบบสำเร็จ
        Session::set('user_id', $user['id']);
        Session::set('username', $user['username']);
        Session::set('email', $user['email']);
        Session::set('fullname', $user['fullname']);
        Session::set('group_id', $user['group_id']);

        // อัปเดตเวลาล็อกอินล่าสุด
        $this->userModel->updateLastLogin($user['id']);

        // บันทึกกิจกรรม
        $this->userModel->logActivity($user['id'], 'login', 'User logged in successfully');

        // ล้าง error message
        if (isset($_SESSION['error'])) {
            unset($_SESSION['error']);
        }

        $this->redirect('/dashboard');
    }

    public function logout()
    {
        // บันทึกกิจกรรมก่อนออกจากระบบ
        if (Session::isLoggedIn()) {
            $this->userModel->logActivity(
                Session::get('user_id'),
                'logout',
                'User logged out successfully'
            );
        }

        // ล้าง session
        Session::destroy();

        $this->redirect('/login');
    }
}
