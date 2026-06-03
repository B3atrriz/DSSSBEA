<?php
class TasksController extends Controller {
    public function __construct() {
        if (!Session::isLoggedIn()) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }
    }
    
    public function index() {
        $taskModel = $this->model('Task');
        $tasks = $taskModel->getAllByUser(Session::get('user_id'));
        $this->view('tasks/index', ['tasks' => $tasks]);
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING);
            $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
            
            $errors = [];
            
            if (empty($title)) {
                $errors[] = "El título es requerido";
            }
            
            if (empty($errors)) {
                $taskModel = $this->model('Task');
                if ($taskModel->create(Session::get('user_id'), $title, $description)) {
                    header('Location: ' . BASE_URL . 'tasks/index');
                    exit;
                }
            }
            
            $this->view('tasks/create', ['errors' => $errors]);
        } else {
            $this->view('tasks/create');
        }
    }
    
    public function edit($id) {
        $taskModel = $this->model('Task');
        $task = $taskModel->getById($id, Session::get('user_id'));
        
        if (!$task) {
            header('Location: ' . BASE_URL . 'tasks/index');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING);
            $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
            $status = $_POST['status'] ?? 'pendiente';
            
            $errors = [];
            
            if (empty($title)) {
                $errors[] = "El título es requerido";
            }
            
            if (!in_array($status, ['pendiente', 'en_progreso', 'completada'])) {
                $errors[] = "Estado inválido";
            }
            
            if (empty($errors)) {
                if ($taskModel->update($id, Session::get('user_id'), $title, $description, $status)) {
                    header('Location: ' . BASE_URL . 'tasks/index');
                    exit;
                }
            }
            
            $this->view('tasks/edit', ['task' => $task, 'errors' => $errors]);
        } else {
            $this->view('tasks/edit', ['task' => $task]);
        }
    }
    
    public function delete($id) {
        $taskModel = $this->model('Task');
        $taskModel->delete($id, Session::get('user_id'));
        header('Location: ' . BASE_URL . 'tasks/index');
        exit;
    }
}