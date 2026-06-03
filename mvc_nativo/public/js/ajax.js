$(document).ready(function() {
    // Cambiar estado de tarea con AJAX
    $('.status-select').on('change', function() {
        var taskId = $(this).data('task-id');
        var status = $(this).val();
        var selectElement = $(this);
        
        $.ajax({
            url: BASE_URL + 'ajax/updateStatus',
            type: 'POST',
            data: {
                task_id: taskId,
                status: status
            },
            dataType: 'json',
            beforeSend: function() {
                selectElement.prop('disabled', true);
            },
            success: function(response) {
                if (response.success) {
                    // Mostrar notificación de éxito
                    showNotification('Estado actualizado correctamente', 'success');
                } else {
                    showNotification('Error al actualizar el estado', 'danger');
                    // Revertir el cambio
                    location.reload();
                }
            },
            error: function() {
                showNotification('Error de conexión', 'danger');
                location.reload();
            },
            complete: function() {
                selectElement.prop('disabled', false);
            }
        });
    });
    
    // Eliminar tarea con AJAX
    $('.delete-task').on('click', function() {
        if (!confirm('¿Estás seguro de eliminar esta tarea?')) {
            return;
        }
        
        var taskId = $(this).data('task-id');
        var button = $(this);
        var row = button.closest('tr');
        
        $.ajax({
            url: BASE_URL + 'ajax/deleteTask',
            type: 'POST',
            data: {
                task_id: taskId
            },
            dataType: 'json',
            beforeSend: function() {
                button.prop('disabled', true);
            },
            success: function(response) {
                if (response.success) {
                    row.fadeOut(400, function() {
                        $(this).remove();
                        if ($('tbody tr').length === 0) {
                            $('tbody').append('<tr><td colspan="5" class="text-center">No hay tareas registradas</td></tr>');
                        }
                    });
                    showNotification('Tarea eliminada correctamente', 'success');
                } else {
                    showNotification('Error al eliminar la tarea', 'danger');
                }
            },
            error: function() {
                showNotification('Error de conexión', 'danger');
            },
            complete: function() {
                button.prop('disabled', false);
            }
        });
    });
    
    // Función para mostrar notificaciones
    function showNotification(message, type) {
        var notification = $('<div>')
            .addClass('alert alert-' + type + ' alert-dismissible fade show position-fixed')
            .css({
                'top': '20px',
                'right': '20px',
                'z-index': '9999'
            })
            .html(`
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `);
        
        $('body').append(notification);
        
        setTimeout(function() {
            notification.fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }
});