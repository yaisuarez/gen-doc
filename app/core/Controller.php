<?php
class Controller
{
    protected $viewPath = '';

    // app/core/Controller.php
    public function view($view, $data = [])
    {
        // สร้าง full path ของ view file
        $viewFile = APP_PATH . '/views/' . $view . '.php';

        // ตรวจสอบว่าไฟล์ view มีอยู่
        if (!file_exists($viewFile)) {
            throw new Exception("View file not found: {$viewFile}");
        }

        // Extract data to variables
        extract($data);

        // เริ่ม output buffering
        ob_start();

        // Include view file
        require_once($viewFile);

        // Get view content
        $content = ob_get_clean();

        // Include layout
        require_once(APP_PATH . '/views/layouts/app.php');
    }

    public function redirect($url)
    {
        header("Location: " . BASE_URL . $url);
        exit();
    }
}
