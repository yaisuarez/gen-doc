<?php
session_start();

// กำหนด path
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', __DIR__);

// Debug mode
error_reporting(E_ALL);
ini_set('display_errors', 1);

// โหลด config
require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/core/helpers.php';
require_once APP_PATH . '/core/MaintenanceMiddleware.php';

// ฟังก์ชัน autoload ที่ถูกต้อง
spl_autoload_register(function ($className) {
    // แปลงชื่อคลาสเป็น path
    $classPath = str_replace('\\', DIRECTORY_SEPARATOR, $className);

    // ลองหาใน directories ต่างๆ
    $directories = [
        APP_PATH . '/controllers/',
        APP_PATH . '/models/',
        APP_PATH . '/core/'
    ];

    foreach ($directories as $directory) {
        $file = $directory . $classPath . '.php';
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }

    return false;
});

// โหลด core classes พื้นฐานด้วยวิธีธรรมดา (เพื่อความแน่ใจ)
$coreFiles = [
    'Database',
    'Model',
    'Controller',
    'Router',
    'Session'
];

foreach ($coreFiles as $file) {
    require_once APP_PATH . '/core/' . $file . '.php';
}

// เริ่มต้น Router
$router = new Router();

// กำหนด routes
$router->get('/', 'AuthController@login');
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@authenticate');
$router->get('/logout', 'AuthController@logout');
$router->get('/dashboard', 'DashboardController@index');

// User Routes
$router->get('/users', 'UserController@index');
$router->get('/users/create', 'UserController@create');
$router->post('/users/store', 'UserController@store');
$router->get('/users/edit/{id}', 'UserController@edit');
$router->post('/users/update/{id}', 'UserController@update');
$router->get('/users/delete/{id}', 'UserController@delete');

// Group Routes
$router->get('/groups', 'GroupController@index');
$router->get('/groups/create', 'GroupController@create');
$router->post('/groups/store', 'GroupController@store');
$router->get('/groups/edit/{id}', 'GroupController@edit');
$router->post('/groups/update/{id}', 'GroupController@update');
$router->get('/groups/delete/{id}', 'GroupController@delete');
$router->get('/groups/members/{id}', 'GroupController@viewMembers');

// Permission Routes
$router->get('/permissions', 'PermissionController@index');
$router->get('/permissions/manage', 'PermissionController@manage');
$router->get('/permissions/create', 'PermissionController@create');
$router->post('/permissions/store', 'PermissionController@store');
$router->get('/permissions/edit/{id}', 'PermissionController@edit');
$router->post('/permissions/update/{id}', 'PermissionController@update');
$router->get('/permissions/delete/{id}', 'PermissionController@delete');
$router->get('/permissions/group/{id}', 'PermissionController@groupPermissions');
$router->post('/permissions/update-group/{id}', 'PermissionController@updateGroupPermissions');

// Activity Log Routes
$router->get('/activity-logs', 'ActivityLogController@index');
$router->get('/activity-logs/show/{id}', 'ActivityLogController@show'); // เปลี่ยนจาก view เป็น show
$router->get('/activity-logs/user/{id}', 'ActivityLogController@userActivities');
$router->get('/activity-logs/delete/{id}', 'ActivityLogController@delete');
$router->post('/activity-logs/cleanup', 'ActivityLogController@cleanup');
$router->get('/activity-logs/export', 'ActivityLogController@export');

// ... existing routes ...

// Settings Routes
$router->get('/settings', 'SettingController@index');
$router->post('/settings/update', 'SettingController@update');
$router->get('/settings/general', 'SettingController@general');
$router->get('/settings/user', 'SettingController@user');
$router->get('/settings/security', 'SettingController@security');
$router->get('/settings/email', 'SettingController@email');
$router->get('/settings/system', 'SettingController@system');
$router->get('/settings/create', 'SettingController@create');
$router->post('/settings/store', 'SettingController@store');
$router->get('/settings/edit/{id}', 'SettingController@edit');
$router->post('/settings/update/{id}', 'SettingController@updateSetting');
$router->get('/settings/delete/{id}', 'SettingController@delete');
$router->get('/settings/maintenance', 'SettingController@maintenance');
$router->post('/settings/maintenance', 'SettingController@maintenance');
$router->post('/settings/test-email', 'SettingController@testEmail');
$router->get('/settings/backup', 'SettingController@backup');
$router->get('/settings/do-backup', 'SettingController@doBackup');

// ... rest of the code ...

// เรียกใช้ router
try {
    $router->dispatch();
} catch (Exception $e) {
    echo "<h2>Error</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<h3>Debug Info:</h3>";
    echo "<pre>";
    debug_print_backtrace();
    echo "</pre>";
}
