<?php
class AuthMiddleware {
    public static function check($permissionName) {
        if (!Session::isLoggedIn()) {
            header('Location: ' . BASE_URL . '/login');
            exit();
        }
        
        // Administrator มีสิทธิ์ทั้งหมด
        if (Session::get('group_id') == 9) {
            return true;
        }
        
        // ตรวจสอบสิทธิ์
        $permissionModel = new Permission();
        $hasPermission = $permissionModel->checkPermission(Session::get('user_id'), $permissionName);
        
        if (!$hasPermission) {
            $_SESSION['error'] = 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้';
            header('Location: ' . BASE_URL . '/dashboard');
            exit();
        }
        
        return true;
    }
}
?>