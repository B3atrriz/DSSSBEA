@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Mis Tareas</h2>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Nueva Tarea
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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
                @forelse($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>{{ Str::limit($task->description, 50) }}</td>
                        <td>
                            <select class="form-select status-select" 
                                    data-task-id="{{ $task->id }}">
                                <option value="pendiente" {{ $task->status == 'pendiente' ? 'selected' : '' }}>
                                    Pendiente
                                </option>
                                <option value="en_progreso" {{ $task->status == 'en_progreso' ? 'selected' : '' }}>
                                    En Progreso
                                </option>
                                <option value="completada" {{ $task->status == 'completada' ? 'selected' : '' }}>
                                    Completada
                                </option>
                            </select>
                        </td>
                        <td>{{ $task->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('tasks.edit', $task) }}" 
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('tasks.destroy', $task) }}" 
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('¿Estás seguro?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay tareas registradas</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('.status-select').on('change', function() {
        var taskId = $(this).data('task-id');
        var status = $(this).val();
        var select = $(this);
        
        $.ajax({
            url: '/tasks/' + taskId + '/status',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                status: status
            },
            success: function(response) {
                if (response.success) {
                    alert('Estado actualizado correctamente');
                }
            },
            error: function() {
                alert('Error al actualizar el estado');
                location.reload();
            }
        });
    });
});
</script>
@endpush
@endsection