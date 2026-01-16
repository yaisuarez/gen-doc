<?php
class MaintenanceMiddleware {
    public static function check() {
        // โหลด Setting model
        if (!class_exists('Setting')) {
            require_once APP_PATH . '/models/Setting.php';
        }
        
        $settingModel = new Setting();
        $maintenanceMode = $settingModel->getValue('maintenance_mode', '0');
        
        // ถ้าเปิดโหมดซ่อมบำรุง
        if ($maintenanceMode == '1') {
            // อนุญาตเฉพาะ Admin
            if (Session::isLoggedIn() && Session::get('group_id') == 1) {
                return true; // Admin เข้าถึงได้
            }
            
            // ผู้ใช้ทั่วไปแสดงหน้า maintenance
            self::showMaintenancePage();
            exit();
        }
        
        return true;
    }
    
    private static function showMaintenancePage() {
        // โหลด Setting model
        if (!class_exists('Setting')) {
            require_once APP_PATH . '/models/Setting.php';
        }
        
        $settingModel = new Setting();
        $message = $settingModel->getValue('maintenance_message', 'ระบบกำลังอยู่ในโหมดซ่อมบำรุง');
        $siteName = $settingModel->getValue('site_name', 'BestTelecom');
        
        http_response_code(503); // Service Unavailable
        
        echo '<!DOCTYPE html>
        <html lang="th">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($siteName) . ' - โหมดซ่อมบำรุง</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .maintenance-container {
                    background: white;
                    border-radius: 15px;
                    padding: 40px;
                    max-width: 600px;
                    text-align: center;
                    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                }
                .maintenance-icon {
                    font-size: 80px;
                    color: #667eea;
                    margin-bottom: 20px;
                }
            </style>
        </head>
        <body>
            <div class="maintenance-container">
                <div class="maintenance-icon">
                    <i class="bi bi-tools"></i>
                </div>
                <h1 class="text-primary">' . htmlspecialchars($siteName) . '</h1>
                <h2 class="mb-4">กำลังอยู่ในโหมดซ่อมบำรุง</h2>
                <div class="alert alert-info">
                    <p class="mb-0">' . nl2br(htmlspecialchars($message)) . '</p>
                </div>
                <p class="text-muted mt-4">
                    เรากำลังดำเนินการปรับปรุงระบบเพื่อการให้บริการที่ดีขึ้น<br>
                    ขออภัยในความไม่สะดวก
                </p>
                <div class="mt-4">
                    <a href="/" class="btn btn-primary">
                        <i class="bi bi-arrow-clockwise"></i> ลองอีกครั้ง
                    </a>
                </div>
            </div>
            
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        </body>
        </html>';
    }
}
?>