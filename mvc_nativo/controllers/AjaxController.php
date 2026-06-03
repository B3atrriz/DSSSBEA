<?php
class AjaxController {
    public function __construct() {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            exit;
        }
    }
    
    public function updateStatus() {
        header('Content-Type: application/json');
        
        $taskId = $_POST['task_id'] ?? null;
        $status = $_POST['status'] ?? null;
        
        if (!$taskId || !$status) {
            echo json_encode(['error' => 'Datos incompletos']);
            return;
        }
        
        if (!in_array($status, ['pendiente', 'en_progreso', 'completada'])) {
            echo json_encode(['error' => 'Estado inválido']);
            return;
        }
        
        $taskModel = new Task();
        $result = $taskModel->updateStatus($taskId, Session::get('user_id'), $status);
        
        echo json_encode(['success' => $result]);
    }
    
    public function deleteTask() {
        header('Content-Type: application/json');
        
        $taskId = $_POST['task_id'] ?? null;
        
        if (!$taskId) {
            echo json_encode(['error' => 'ID de tarea requerido']);
            return;
        }
        
        $taskModel = new Task();
        $result = $taskModel->delete($taskId, Session::get('user_id'));
        
        echo json_encode(['success' => $result]);
    }
}