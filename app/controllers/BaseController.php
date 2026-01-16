<?php
class BaseController
{
    protected $db;

    public function __construct()
    {
        Session::start();
        $this->db = new Database();
        $this->initModels();
    }

    protected function initModels()
    {
        // ไม่ต้องทำอะไรที่นี่ ให้ subclass จัดการเอง
    }

    protected function loadModel($modelName)
    {
        $modelFile = APP_PATH . '/models/' . $modelName . '.php';
        if (file_exists($modelFile) && !class_exists($modelName)) {
            require_once $modelFile;
            return true;
        }
        return false;
    }

    // ใน BaseController.php
    public function view($view, $data = [])
    {
        extract($data);

        $viewFile = APP_PATH . "/views/{$view}.php";

        if (file_exists($viewFile)) {
            ob_start();
            require_once $viewFile;
            $content = ob_get_clean();

            // ส่ง $content ไปยัง layout
            $data['content'] = $content;

            // กำหนด default layout
            $layout = $data['layout'] ?? null;

            if ($layout === 'auth') {
                require_once APP_PATH . '/views/layouts/auth.php';
            } elseif (Session::isLoggedIn()) {
                require_once APP_PATH . '/views/layouts/app.php';
            } else {
                require_once APP_PATH . '/views/layouts/auth.php';
            }
        } else {
            die("View not found: {$view}");
        }
    }

    protected function redirect($url)
    {
        header("Location: " . BASE_URL . $url);
        exit();
    }
}
