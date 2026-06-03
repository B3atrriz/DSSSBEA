<?php
class AuthController extends Controller {
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $userModel = $this->model('User');
            $user = $userModel->login($email, $password);
            
            if ($user) {
                Session::set('user_id', $user['id']);
                Session::set('user_name', $user['name']);
                header('Location: /tasks/index');
                exit;
            } else {
                $error = "Credenciales inválidas";
                $this->view('auth/login', ['errors' => [$error]]);
            }
        } else {
            $this->view('auth/login');
        }
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            
            $errors = [];
            
            if (empty($name)) $errors[] = "Nombre requerido";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email inválido";
            if (strlen($password) < 6) $errors[] = "Contraseña mínimo 6 caracteres";
            if ($password !== $confirm) $errors[] = "Contraseñas no coinciden";
            
            $userModel = $this->model('User');
            if ($userModel->findByEmail($email)) {
                $errors[] = "El email ya está registrado";
            }
            
            if (empty($errors)) {
                if ($userModel->register($name, $email, $password)) {
                    header('Location: /auth/login');
                    exit;
                } else {
                    $errors[] = "Error al registrar";
                }
            }
            
            $this->view('auth/register', ['errors' => $errors]);
        } else {
            $this->view('auth/register');
        }
    }
    
    public function logout() {
        Session::destroy();
        header('Location: /auth/login');
        exit;
    }
}