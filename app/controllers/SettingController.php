<?php
class SettingController extends BaseController
{
    private $settingModel;

    public function __construct()
    {
        parent::__construct();
        Session::requireLogin();

        // ตรวจสอบสิทธิ์ settings_read และ settings_update
        if (Session::get('group_id') != 1) { // ไม่ใช่ Admin
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }

        $this->initModels();
    }

    protected function initModels()
    {
        $this->loadModel('Setting');
        $this->loadModel('User');

        $this->settingModel = new Setting();
    }

    public function index()
    {
        $settingsByCategory = $this->settingModel->getAllByCategory();
        $categories = $this->settingModel->getCategories();

        $data = [
            'title' => 'ตั้งค่าระบบ',
            'settingsByCategory' => $settingsByCategory,
            'categories' => $categories
        ];

        $this->view('settings/index', $data);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/settings');
            return;
        }

        $data = $_POST;
        $success = true;

        foreach ($data as $key => $value) {
            if (strpos($key, 'setting_') === 0) {
                $settingKey = substr($key, 8); // ลบ 'setting_' ออก

                // สำหรับ checkbox ที่ไม่ได้ถูกเลือก
                if ($this->isCheckboxSetting($settingKey) && $value !== '1') {
                    $value = '0';
                }

                if (!$this->settingModel->setValue($settingKey, $value)) {
                    $success = false;
                    error_log("Failed to update setting: {$settingKey}");
                }
            }
        }

        if ($success) {
            // บันทึกกิจกรรม
            $this->userModel->logActivity(
                Session::get('user_id'),
                'settings_update',
                'Updated system settings'
            );

            $_SESSION['success'] = 'อัปเดตการตั้งค่าสำเร็จ';
        } else {
            $_SESSION['error'] = 'อัปเดตการตั้งค่าบางส่วนไม่สำเร็จ';
        }

        $this->redirect('/settings');
    }

    public function general()
    {
        $settings = $this->settingModel->getAllByCategory();

        $data = [
            'title' => 'ตั้งค่าทั่วไป',
            'settings' => $settings['general'] ?? [],
            'category' => 'general'
        ];

        $this->view('settings/category', $data);
    }

    public function user()
    {
        $settings = $this->settingModel->getAllByCategory();

        $data = [
            'title' => 'ตั้งค่าผู้ใช้',
            'settings' => $settings['user'] ?? [],
            'category' => 'user'
        ];

        $this->view('settings/category', $data);
    }

    public function security()
    {
        $settings = $this->settingModel->getAllByCategory();

        $data = [
            'title' => 'ตั้งค่าความปลอดภัย',
            'settings' => $settings['security'] ?? [],
            'category' => 'security'
        ];

        $this->view('settings/category', $data);
    }

    public function email()
    {
        $settings = $this->settingModel->getAllByCategory();

        $data = [
            'title' => 'ตั้งค่าอีเมล',
            'settings' => $settings['email'] ?? [],
            'category' => 'email'
        ];

        $this->view('settings/category', $data);
    }

    public function system()
    {
        $settings = $this->settingModel->getAllByCategory();

        $data = [
            'title' => 'ตั้งค่าระบบ',
            'settings' => $settings['system'] ?? [],
            'category' => 'system'
        ];

        $this->view('settings/category', $data);
    }

    public function create()
    {
        $categories = $this->settingModel->getCategories();

        $data = [
            'title' => 'เพิ่มการตั้งค่าใหม่',
            'categories' => $categories
        ];

        $this->view('settings/create', $data);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/settings');
            return;
        }

        $data = [
            'key' => trim($_POST['key'] ?? ''),
            'value' => trim($_POST['value'] ?? ''),
            'label' => trim($_POST['label'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'category' => trim($_POST['category'] ?? 'general'),
            'type' => trim($_POST['type'] ?? 'text'),
            'options' => trim($_POST['options'] ?? ''),
            'order' => (int)$_POST['order'] ?? 0,
            'is_public' => isset($_POST['is_public']) ? 1 : 0
        ];

        // ตรวจสอบข้อมูล
        if (empty($data['key']) || empty($data['label'])) {
            $_SESSION['error'] = 'กรุณากรอกข้อมูลให้ครบถ้วน';
            $this->redirect('/settings/create');
            return;
        }

        // ตรวจสอบว่ามี key นี้แล้วหรือไม่
        $existing = $this->settingModel->getByKey($data['key']);
        if ($existing) {
            $_SESSION['error'] = 'การตั้งค่านี้มีอยู่แล้ว';
            $this->redirect('/settings/create');
            return;
        }

        $settingId = $this->settingModel->insert($data);

        if ($settingId) {
            // บันทึกกิจกรรม
            $this->userModel->logActivity(
                Session::get('user_id'),
                'setting_create',
                'Created new setting: ' . $data['key']
            );

            $_SESSION['success'] = 'เพิ่มการตั้งค่าสำเร็จ';
            $this->redirect('/settings');
        } else {
            $_SESSION['error'] = 'เพิ่มการตั้งค่าไม่สำเร็จ';
            $this->redirect('/settings/create');
        }
    }

    public function edit($id)
    {
        $setting = $this->settingModel->find($id);

        if (!$setting) {
            $_SESSION['error'] = 'ไม่พบการตั้งค่าที่ต้องการแก้ไข';
            $this->redirect('/settings');
            return;
        }

        $categories = $this->settingModel->getCategories();

        $data = [
            'title' => 'แก้ไขการตั้งค่า: ' . $setting['label'],
            'setting' => $setting,
            'categories' => $categories
        ];

        $this->view('settings/edit', $data);
    }

    public function updateSetting($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/settings');
            return;
        }

        $setting = $this->settingModel->find($id);
        if (!$setting) {
            $_SESSION['error'] = 'ไม่พบการตั้งค่าที่ต้องการแก้ไข';
            $this->redirect('/settings');
            return;
        }

        $data = [
            'label' => trim($_POST['label'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'category' => trim($_POST['category'] ?? 'general'),
            'type' => trim($_POST['type'] ?? 'text'),
            'options' => trim($_POST['options'] ?? ''),
            'order' => (int)$_POST['order'] ?? 0,
            'is_public' => isset($_POST['is_public']) ? 1 : 0
        ];

        // ตรวจสอบข้อมูล
        if (empty($data['label'])) {
            $_SESSION['error'] = 'กรุณากรอกชื่อแสดงผล';
            $this->redirect("/settings/edit/{$id}");
            return;
        }

        $result = $this->settingModel->update($id, $data);

        if ($result) {
            // บันทึกกิจกรรม
            $this->userModel->logActivity(
                Session::get('user_id'),
                'setting_update',
                'Updated setting: ' . $setting['key']
            );

            $_SESSION['success'] = 'อัปเดตการตั้งค่าสำเร็จ';
        } else {
            $_SESSION['error'] = 'อัปเดตการตั้งค่าไม่สำเร็จ';
        }

        $this->redirect('/settings');
    }

    public function delete($id)
    {
        $setting = $this->settingModel->find($id);

        if (!$setting) {
            $_SESSION['error'] = 'ไม่พบการตั้งค่าที่ต้องการลบ';
            $this->redirect('/settings');
            return;
        }

        // ตรวจสอบว่าไม่ใช่การตั้งค่าระบบสำคัญ
        $importantSettings = ['site_name', 'admin_email', 'timezone'];
        if (in_array($setting['key'], $importantSettings)) {
            $_SESSION['error'] = 'ไม่สามารถลบการตั้งค่าระบบสำคัญได้';
            $this->redirect('/settings');
            return;
        }

        $result = $this->settingModel->delete($id);

        if ($result) {
            // บันทึกกิจกรรม
            $this->userModel->logActivity(
                Session::get('user_id'),
                'setting_delete',
                'Deleted setting: ' . $setting['key']
            );

            $_SESSION['success'] = 'ลบการตั้งค่าสำเร็จ';
        } else {
            $_SESSION['error'] = 'ลบการตั้งค่าไม่สำเร็จ';
        }

        $this->redirect('/settings');
    }

    public function testEmail()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/settings/email');
            return;
        }

        $to = trim($_POST['test_email'] ?? '');

        if (empty($to) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'กรุณากรอกอีเมลที่ถูกต้อง';
            $this->redirect('/settings/email');
            return;
        }

        // กำหนดค่าจากการตั้งค่า
        $smtpHost = $this->settingModel->getValue('smtp_host', '');
        $smtpPort = $this->settingModel->getValue('smtp_port', '587');
        $smtpUsername = $this->settingModel->getValue('smtp_username', '');
        $smtpPassword = $this->settingModel->getValue('smtp_password', '');
        $smtpEncryption = $this->settingModel->getValue('smtp_encryption', 'tls');
        $fromEmail = $this->settingModel->getValue('from_email', 'noreply@besttelecom.com');
        $fromName = $this->settingModel->getValue('from_name', 'BestTelecom System');

        // ตรวจสอบว่าตั้งค่า SMTP แล้วหรือไม่
        if (empty($smtpHost) || empty($smtpUsername) || empty($smtpPassword)) {
            $_SESSION['error'] = 'กรุณาตั้งค่า SMTP ก่อนทดสอบ';
            $this->redirect('/settings/email');
            return;
        }

        try {
            // ใช้ PHPMailer หรือ SwiftMailer สำหรับส่งอีเมลจริง
            // ตัวอย่างนี้ใช้ฟังก์ชัน mail() พื้นฐาน
            $subject = 'ทดสอบการตั้งค่าอีเมล - BestTelecom System';
            $message = "อีเมลทดสอบจาก BestTelecom System\n\n";
            $message .= "เวลา: " . date('d/m/Y H:i:s') . "\n";
            $message .= "จาก: {$fromName} <{$fromEmail}>\n";
            $message .= "ถึง: {$to}\n\n";
            $message .= "นี่คืออีเมลทดสอบเพื่อยืนยันว่าการตั้งค่าอีเมลทำงานได้ถูกต้อง\n";
            $message .= "หากคุณได้รับอีเมลนี้ แสดงว่าการตั้งค่าอีเมลทำงานได้ปกติ";

            $headers = "From: {$fromName} <{$fromEmail}>\r\n";
            $headers .= "Reply-To: {$fromEmail}\r\n";
            $headers .= "X-Mailer: PHP/" . phpversion();

            if (mail($to, $subject, $message, $headers)) {
                $_SESSION['success'] = 'ส่งอีเมลทดสอบสำเร็จไปยัง: ' . $to;

                // บันทึกกิจกรรม
                $this->userModel->logActivity(
                    Session::get('user_id'),
                    'email_test',
                    'Sent test email to: ' . $to
                );
            } else {
                $_SESSION['error'] = 'ส่งอีเมลทดสอบไม่สำเร็จ';
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'เกิดข้อผิดพลาด: ' . $e->getMessage();
        }

        $this->redirect('/settings/email');
    }

    public function maintenance()
    {
        $maintenanceMode = $this->settingModel->getValue('maintenance_mode', '0');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mode = isset($_POST['enable']) ? '1' : '0';
            $message = trim($_POST['message'] ?? 'ระบบกำลังอยู่ในโหมดซ่อมบำรุง');

            $this->settingModel->setValue('maintenance_mode', $mode);
            $this->settingModel->setValue('maintenance_message', $message);

            // บันทึกกิจกรรม
            $action = $mode == '1' ? 'maintenance_enable' : 'maintenance_disable';
            $this->userModel->logActivity(
                Session::get('user_id'),
                $action,
                $mode == '1' ? 'Enabled maintenance mode' : 'Disabled maintenance mode'
            );

            $_SESSION['success'] = $mode == '1'
                ? 'เปิดโหมดซ่อมบำรุงสำเร็จ'
                : 'ปิดโหมดซ่อมบำรุงสำเร็จ';

            $this->redirect('/settings/maintenance');
        }

        $maintenanceMessage = $this->settingModel->getValue('maintenance_message', 'ระบบกำลังอยู่ในโหมดซ่อมบำรุง');

        $data = [
            'title' => 'โหมดซ่อมบำรุง',
            'maintenanceMode' => $maintenanceMode,
            'maintenanceMessage' => $maintenanceMessage
        ];

        $this->view('settings/maintenance', $data);
    }

    public function backup()
    {
        $data = [
            'title' => 'สำรองข้อมูลและกู้คืน'
        ];

        $this->view('settings/backup', $data);
    }

    public function doBackup()
    {
        // ตรวจสอบสิทธิ์
        if (Session::get('group_id') != 1) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์ใช้งานฟังก์ชันนี้';
            $this->redirect('/settings/backup');
            return;
        }

        try {
            $backupFile = $this->createDatabaseBackup();

            // บันทึกกิจกรรม
            $this->userModel->logActivity(
                Session::get('user_id'),
                'backup_create',
                'Created database backup: ' . basename($backupFile)
            );

            $_SESSION['success'] = 'สำรองข้อมูลสำเร็จ';
            $this->redirect('/settings/backup');
        } catch (Exception $e) {
            $_SESSION['error'] = 'สำรองข้อมูลไม่สำเร็จ: ' . $e->getMessage();
            $this->redirect('/settings/backup');
        }
    }

    private function createDatabaseBackup()
    {
        $config = require APP_PATH . '/config/database.php';

        $backupDir = BASE_PATH . '/backups/';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $backupDir . $filename;

        $command = sprintf(
            'mysqldump --user=%s --password=%s --host=%s %s > %s',
            escapeshellarg($config['DB_USER']),
            escapeshellarg($config['DB_PASS']),
            escapeshellarg($config['DB_HOST']),
            escapeshellarg($config['DB_NAME']),
            escapeshellarg($filepath)
        );

        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new Exception('Backup command failed');
        }

        return $filepath;
    }

    private function isCheckboxSetting($key)
    {
        $setting = $this->settingModel->getByKey($key);
        return $setting && $setting['type'] === 'checkbox';
    }
}
