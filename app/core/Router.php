<?php
class Router
{
    private $routes = [];
    private $url;

    public function __construct($url = '')
    {
        if (empty($url)) {
            $url = $_GET['url'] ?? '';
        }

        // Normalize URL
        $this->url = '/' . trim($url, '/');
        if ($this->url === '//') {
            $this->url = '/';
        }
    }

    public function get($path, $controllerAction)
    {
        // Normalize route path
        $path = '/' . trim($path, '/');
        if ($path === '//') {
            $path = '/';
        }
        $this->routes['GET'][$path] = $controllerAction;
    }

    public function post($path, $controllerAction)
    {
        // Normalize route path
        $path = '/' . trim($path, '/');
        if ($path === '//') {
            $path = '/';
        }
        $this->routes['POST'][$path] = $controllerAction;
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = $this->url;

        // Debug
        error_log("Router dispatch: Method=$method, Path=$path");

        // Check exact match first
        if (isset($this->routes[$method][$path])) {
            $controllerAction = $this->routes[$method][$path];
            $this->callController($controllerAction);
            return;
        }

        // Check dynamic routes
        $this->handleDynamicRoute($method, $path);
    }

    private function callController($controllerAction, $params = [])
    {
        list($controllerName, $methodName) = explode('@', $controllerAction);

        $controllerFile = APP_PATH . "/controllers/{$controllerName}.php";

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $controllerName();

            if (method_exists($controller, $methodName)) {
                if (!empty($params)) {
                    // Convert string parameters to appropriate types
                    $processedParams = array_map(function ($param) {
                        if (is_numeric($param)) {
                            return (int)$param;
                        }
                        return $param;
                    }, $params);

                    call_user_func_array([$controller, $methodName], $processedParams);
                } else {
                    $controller->$methodName();
                }
            } else {
                http_response_code(500);
                die("Method not found: {$methodName} in {$controllerName}");
            }
        } else {
            http_response_code(500);
            die("Controller not found: {$controllerName}");
        }
    }

    private function handleDynamicRoute($method, $path)
    {
        foreach ($this->routes[$method] as $route => $controllerAction) {
            $pattern = $this->convertToPattern($route);

            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches); // Remove full match

                // Debug
                error_log("Route matched: {$route} -> {$controllerAction}");
                error_log("Params: " . implode(', ', $matches));

                $this->callController($controllerAction, $matches);
                return;
            }
        }

        // No route found
        http_response_code(404);

        // If it's an API request, return JSON
        if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
            header('Content-Type: application/json');
            echo json_encode([
                'error' => 'Not Found',
                'message' => 'The requested URL was not found on this server.',
                'path' => $path
            ]);
        } else {
            // Otherwise show HTML error page
            echo '<!DOCTYPE html>
            <html>
            <head>
                <title>404 - Page Not Found</title>
                <style>
                    body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                    h1 { color: #dc3545; }
                    .debug { background: #f8f9fa; padding: 20px; margin: 20px auto; max-width: 800px; text-align: left; }
                </style>
            </head>
            <body>
                <h1>404 - Page not found</h1>
                <p>Requested URL: <code>' . htmlspecialchars($path) . '</code></p>
                
                <div class="debug">
                    <h3>Available routes for ' . $method . ':</h3>
                    <ul>';

            foreach ($this->routes[$method] as $route => $action) {
                echo '<li><code>' . $route . '</code> → ' . $action . '</li>';
            }

            echo '</ul>
                </div>
            </body>
            </html>';
        }
    }

    private function convertToPattern($route)
    {
        // Escape forward slashes
        $pattern = str_replace('/', '\\/', $route);

        // Replace {param} with regex capture group
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^\/]+)', $pattern);

        return '/^' . $pattern . '$/';
    }
}
