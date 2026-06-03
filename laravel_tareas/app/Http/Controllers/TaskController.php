<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $tasks = Task::byUser(Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();
        
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        
        Task::create($validated);

        return redirect()->route('tasks.index')
                        ->with('success', 'Tarea creada exitosamente');
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);
        
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'status' => 'required|in:pendiente,en_progreso,completada',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
                        ->with('success', 'Tarea actualizada exitosamente');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        
        $task->delete();

        return redirect()->route('tasks.index')
                        ->with('success', 'Tarea eliminada exitosamente');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $this->authorize('update', $task);
        
        $validated = $request->validate([
            'status' => 'required|in:pendiente,en_progreso,completada',
        ]);

        $task->update(['status' => $validated['status']]);

        return response()->json(['success' => true]);
    }
}