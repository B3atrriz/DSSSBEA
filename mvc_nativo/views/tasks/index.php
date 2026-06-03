<?php
$title = 'Mis Tareas';
require_once __DIR__ . '/../templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Mis Tareas</h2>
    <a href="<?php echo BASE_URL; ?>tasks/create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nueva Tarea
    </a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($tasks)): ?>
                <tr>
                    <td colspan="5" class="text-center">No hay tareas registradas</td>
                </tr>
            <?php else: ?>
                <?php foreach($tasks as $task): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($task['title']); ?></td>
                        <td><?php echo htmlspecialchars(substr($task['description'], 0, 50)); ?></td>
                        <td>
                            <select class="form-select status-select" 
                                    data-task-id="<?php echo $task['id']; ?>">
                                <option value="pendiente" <?php echo $task['status'] == 'pendiente' ? 'selected' : ''; ?>>
                                    Pendiente
                                </option>
                                <option value="en_progreso" <?php echo $task['status'] == 'en_progreso' ? 'selected' : ''; ?>>
                                    En Progreso
                                </option>
                                <option value="completada" <?php echo $task['status'] == 'completada' ? 'selected' : ''; ?>>
                                    Completada
                                </option>
                            </select>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($task['created_at'])); ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>tasks/edit/<?php echo $task['id']; ?>" 
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="btn btn-sm btn-danger delete-task" 
                                    data-task-id="<?php echo $task['id']; ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$extra_js = BASE_URL . 'public/js/ajax.js';
require_once __DIR__ . '/../templates/footer.php';
?>