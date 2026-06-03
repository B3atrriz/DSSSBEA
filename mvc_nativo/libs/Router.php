<?php
class Router {
    public function run() {
        $url = isset($_GET['url']) ? $_GET['url'] : 'auth/login';
        $url = rtrim($url, '/');
        $url = explode('/', $url);
        
        $controller = !empty($url[0]) ? ucfirst($url[0]) . 'Controller' : 'AuthController';
        $method = isset($url[1]) ? $url[1] : 'login';
        $params = array_slice($url, 2);
        
        $controllerFile = '../controllers/' . $controller . '.php';
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $controller();
            
            if (method_exists($controller, $method)) {
                call_user_func_array([$controller, $method], $params);
            } else {
                echo "Método no encontrado: " . $method;
            }
        } else {
            echo "Controlador no encontrado: " . $controller;
        }
    }
}