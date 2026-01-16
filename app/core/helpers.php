<?php
// ฟังก์ชันช่วยเหลือสำหรับการตั้งค่า
function setting($key, $default = null)
{
    static $settings = null;

    if ($settings === null) {
        if (!class_exists('Setting')) {
            require_once APP_PATH . '/models/Setting.php';
        }
        $settingModel = new Setting();
        $settings = $settingModel->getSettingsArray();
    }

    return $settings[$key] ?? $default;
}

function is_maintenance_mode()
{
    return setting('maintenance_mode', '0') == '1';
}

function site_name()
{
    return setting('site_name', 'BestTelecom');
}

function site_description()
{
    return setting('site_description', 'ระบบจัดการ BestTelecom');
}

function format_date($date, $format = null)
{
    if ($format === null) {
        $format = setting('date_format', 'd/m/Y');
    }
    return date($format, strtotime($date));
}

function format_time($time, $format = null)
{
    if ($format === null) {
        $format = setting('time_format', 'H:i:s');
    }
    return date($format, strtotime($time));
}

function items_per_page()
{
    return (int)setting('items_per_page', 20);
}

function user_avatar($userId, $fullname = '', $size = 'md')
{
    $initial = !empty($fullname) ? strtoupper(substr($fullname, 0, 1)) : 'U';
    $colors = ['#007bff', '#28a745', '#dc3545', '#ffc107', '#17a2b8'];
    $colorIndex = $userId % count($colors);
    $bgColor = $colors[$colorIndex];

    $sizes = [
        'xs' => ['size' => '20px', 'font' => '12px'],
        'sm' => ['size' => '30px', 'font' => '14px'],
        'md' => ['size' => '40px', 'font' => '16px'],
        'lg' => ['size' => '80px', 'font' => '32px'],
        'xl' => ['size' => '120px', 'font' => '48px']
    ];

    $sizeConfig = $sizes[$size] ?? $sizes['md'];

    return '<div class="img-circle d-flex align-items-center justify-content-center" 
             style="width: ' . $sizeConfig['size'] . '; height: ' . $sizeConfig['size'] . '; 
                    background-color: ' . $bgColor . '; color: white; 
                    font-weight: bold; font-size: ' . $sizeConfig['font'] . ';">
            ' . $initial . '
            </div>';
}

function brand_logo()
{
    return '<div class="brand-image img-circle elevation-3 d-flex align-items-center justify-content-center" 
             style="width: 33px; height: 33px; background-color: #007bff; color: white; font-weight: bold;">
            <span style="font-size: 16px;">BT</span>
            </div>';
}
