<?php
class Autoloader {
    public static function register() {
        spl_autoload_register(function ($class) {
            $base_dir = __DIR__ . '/';
            
            $folders = [
                'core/',
                'controllers/',
                'models/',
                'views/',
                'config/'
            ];
            
            foreach ($folders as $folder) {
                $file = $base_dir . $folder . $class . '.php';
                if (file_exists($file)) {
                    require $file;
                    return true;
                }
            }
            
            return false;
        });
    }
}
?>