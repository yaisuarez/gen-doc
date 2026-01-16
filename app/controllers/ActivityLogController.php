<?php
class ActivityLogController extends BaseController {
    private $activityLogModel;
    private $userModel;
    
    public function __construct() {
        parent::__construct();
        Session::requireLogin();
        
        // ตรวจสอบสิทธิ์ activitylog_read
        if (Session::get('group_id') != 1) { // ไม่ใช่ Admin
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            $this->redirect('/dashboard');
            return;
        }
        
        $this->initModels();
    }
    
    protected function initModels() {
        $this->loadModel('ActivityLog');
        $this->loadModel('User');
        
        $this->activityLogModel = new ActivityLog();
        $this->userModel = new User();
    }
    
    public function index() {
        // รับค่าการค้นหา
        $search = $_GET['search'] ?? '';
        $action = $_GET['action'] ?? '';
        $userId = $_GET['user_id'] ?? '';
        $limit = $_GET['limit'] ?? 50;
        
        // ดึงข้อมูลบันทึกกิจกรรม
        if (!empty($search)) {
            $logs = $this->activityLogModel->searchLogs($search, $limit);
        } elseif (!empty($action)) {
            $logs = $this->activityLogModel->getByAction($action, $limit);
        } elseif (!empty($userId)) {
            $logs = $this->activityLogModel->getByUserId($userId, $limit);
        } else {
            $logs = $this->activityLogModel->getAllWithUserInfo($limit);
        }
        
        // ดึงสถิติ
        $todayCount = $this->activityLogModel->getTodayActivityCount();
        $topActions = $this->activityLogModel->getTopActions(5);
        $stats = $this->activityLogModel->getStats(7);
        
        // ดึงผู้ใช้ทั้งหมดสำหรับ dropdown
        $users = $this->userModel->all();
        
        // ดึง action ทั้งหมดที่ไม่ซ้ำ
        $allActions = $this->getAllActions();
        
        $data = [
            'title' => 'บันทึกกิจกรรมระบบ',
            'logs' => $logs,
            'todayCount' => $todayCount,
            'topActions' => $topActions,
            'stats' => $stats,
            'users' => $users,
            'allActions' => $allActions,
            'search' => $search,
            'selectedAction' => $action,
            'selectedUserId' => $userId,
            'selectedLimit' => $limit,
            'active_menu' => 'activity-logs'  // เพิ่ม active_menu
        ];
        
        $this->view('activitylogs/index', $data);
    }
    
    public function show($id) {  // เปลี่ยนชื่อจาก view() เป็น show()
        $log = $this->activityLogModel->find($id);
        
        if (!$log) {
            $_SESSION['error'] = 'ไม่พบบันทึกกิจกรรมที่ต้องการ';
            $this->redirect('/activity-logs');
            return;
        }
        
        // ดึงข้อมูลผู้ใช้
        $user = $this->userModel->find($log['user_id']);
        
        $data = [
            'title' => 'รายละเอียดบันทึกกิจกรรม',
            'log' => $log,
            'user' => $user,
            'active_menu' => 'activity-logs'
        ];
        
        $this->view('activitylogs/view', $data);
    }
    
    public function userActivities($userId) {
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'ไม่พบผู้ใช้';
            $this->redirect('/activity-logs');
            return;
        }
        
        $logs = $this->activityLogModel->getByUserId($userId);
        $activityCount = $this->activityLogModel->getActivityCountByUser($userId);
        
        $data = [
            'title' => 'กิจกรรมของ: ' . $user['fullname'],
            'user' => $user,
            'logs' => $logs,
            'activityCount' => $activityCount,
            'active_menu' => 'activity-logs'
        ];
        
        $this->view('activitylogs/user', $data);
    }
    
    public function delete($id) {
        $log = $this->activityLogModel->find($id);
        
        if (!$log) {
            $_SESSION['error'] = 'ไม่พบบันทึกกิจกรรมที่ต้องการลบ';
            $this->redirect('/activity-logs');
            return;
        }
        
        $result = $this->activityLogModel->delete($id);
        
        if ($result) {
            // บันทึกกิจกรรมการลบ
            $this->userModel->logActivity(
                Session::get('user_id'),
                'activitylog_delete',
                'Deleted activity log ID: ' . $id
            );
            
            $_SESSION['success'] = 'ลบบันทึกกิจกรรมสำเร็จ';
        } else {
            $_SESSION['error'] = 'ลบบันทึกกิจกรรมไม่สำเร็จ';
        }
        
        $this->redirect('/activity-logs');
    }
    
    public function cleanup() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/activity-logs');
            return;
        }
        
        $days = (int)$_POST['days'] ?? 90;
        
        if ($days < 30) {
            $_SESSION['error'] = 'ไม่สามารถลบบันทึกกิจกรรมที่น้อยกว่า 30 วัน';
            $this->redirect('/activity-logs');
            return;
        }
        
        $result = $this->activityLogModel->cleanupOldLogs($days);
        
        if ($result) {
            // บันทึกกิจกรรมการล้างข้อมูล
            $this->userModel->logActivity(
                Session::get('user_id'),
                'activitylog_cleanup',
                'Cleaned up activity logs older than ' . $days . ' days'
            );
            
            $_SESSION['success'] = 'ล้างข้อมูลบันทึกกิจกรรมเก่าสำเร็จ';
        } else {
            $_SESSION['error'] = 'ล้างข้อมูลบันทึกกิจกรรมไม่สำเร็จ';
        }
        
        $this->redirect('/activity-logs');
    }
    
    public function export() {
        // จำกัดการ export เฉพาะ Admin
        if (Session::get('group_id') != 1) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์ใช้งานฟังก์ชันนี้';
            $this->redirect('/activity-logs');
            return;
        }
        
        $type = $_GET['type'] ?? 'csv';
        $days = (int)$_GET['days'] ?? 30;
        
        if ($type === 'csv') {
            $this->exportToCSV($days);
        } else {
            $_SESSION['error'] = 'รูปแบบการ export ไม่รองรับ';
            $this->redirect('/activity-logs');
        }
    }
    
    private function exportToCSV($days) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=activity_logs_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        
        // เขียน header
        fputcsv($output, [
            'ID', 'วันที่', 'เวลา', 'ผู้ใช้', 'กิจกรรม', 'รายละเอียด', 'IP Address'
        ]);
        
        // ดึงข้อมูล
        $sql = "SELECT 
                    al.id,
                    DATE(al.created_at) as date,
                    TIME(al.created_at) as time,
                    u.username,
                    u.fullname,
                    al.action,
                    al.details,
                    al.ip_address
                FROM tbl_activity_log al 
                LEFT JOIN tbl_user u ON al.user_id = u.id 
                WHERE al.created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                ORDER BY al.created_at DESC";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $days);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // เขียนข้อมูล
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, [
                $row['id'],
                $row['date'],
                $row['time'],
                $row['fullname'] . ' (' . $row['username'] . ')',
                $row['action'],
                $row['details'],
                $row['ip_address']
            ]);
        }
        
        fclose($output);
        exit();
    }
    
    private function getAllActions() {
        $sql = "SELECT DISTINCT action FROM tbl_activity_log ORDER BY action";
        $result = $this->db->query($sql);
        
        $actions = [];
        while ($row = $result->fetch_assoc()) {
            $actions[] = $row['action'];
        }
        
        return $actions;
    }
}
?>