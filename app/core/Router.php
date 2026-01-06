<?php
// app/core/Router.php
namespace App\Core;

class Router {
    protected $controller = 'AuthController'; // Default to Auth
    protected $method = 'login'; // Default method
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        if (isset($url[0])) {
            $controllerName = ucfirst($url[0]) . 'Controller';
            if (file_exists('../app/controllers/' . $controllerName . '.php')) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        require_once '../app/controllers/' . $this->controller . '.php';

        $this->controller = "App\\Controllers\\" . $this->controller;
        $this->controller = new $this->controller;

        // Set default method based on controller
        if ($this->controller instanceof \App\Controllers\AuthController) {
            $this->method = 'login';
        } else {
            $this->method = 'dashboard'; // Default for Student, Supervisor, Admin
        }

        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        $this->params = $url ? array_values($url) : [];

        try {
            call_user_func_array([$this->controller, $this->method], $this->params);
        } catch (\Throwable $e) {
            // Log error instead of displaying it
            error_log("Router Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
            error_log($e->getTraceAsString());
            
            // Check if this is an AJAX request
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                // Return JSON error for AJAX requests
                header('Content-Type: application/json');
                http_response_code(500);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'حدث خطأ في الخادم'
                ]);
            } else {
                // Show error page for regular requests
                echo "<!DOCTYPE html><html><head><title>خطأ</title></head><body>";
                echo "<h1>حدث خطأ</h1>";
                echo "<p>عذراً، حدث خطأ أثناء معالجة طلبك.</p>";
                echo "</body></html>";
            }
            exit;
        }
    }

    public function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
