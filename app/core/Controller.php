<?php
// app/core/Controller.php
namespace App\Core;

class Controller {
    public function model($model) {
        if (file_exists('../app/models/' . $model . '.php')) {
            require_once '../app/models/' . $model . '.php';
            // Assume models are in App\Models namespace
            $modelClass = "App\\Models\\" . $model;
            return new $modelClass();
        }
        return null;
    }

    public function view($view, $data = []) {
        if (file_exists('../app/views/' . $view . '.php')) {
            extract($data);
            require_once '../app/views/' . $view . '.php';
        } else {
            die("View does not exist: " . $view);
        }
    }
    
    // Helper for JSON responses
    public function jsonResponse($data, $statusCode = 200) {
        // Clean any output that might have been sent (warnings, errors, etc.)
        if (ob_get_length()) {
            ob_clean();
        }
        
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }
}
