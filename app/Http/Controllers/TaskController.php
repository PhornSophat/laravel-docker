<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     * Users only see tasks they're authorized to view.
     */
    public function index()
    {
        $this->authorize('viewAny', Task::class);

        $user = auth()->user();
        
        // Admin sees all tasks
        if ($user->hasRole('admin')) {
            $tasks = Task::with(['project', 'assignee'])->get();
        }
        // Manager sees tasks in their projects
        elseif ($user->hasRole('manager')) {
            $tasks = Task::with(['project', 'assignee'])
                ->whereHas('project', fn($q) => $q->where('created_by', $user->id))
                ->get();
        }
        // Staff sees only their assigned tasks
        else {
            $tasks = Task::with(['project', 'assignee'])
                ->where('assigned_to', $user->id)
                ->get();
        }

        return response()->json($tasks);
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Task::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'sometimes|in:pending,in_progress,completed',
        ]);

        $task = Task::create($validated);
        return response()->json($task->load(['project', 'assignee']), 201);
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        // Policy check: can user view this specific task?
        $this->authorize('view', $task);

        return response()->json($task->load(['project', 'assignee']));
    }

    /**
     * Update the specified task.
     */
    public function update(Request $request, Task $task)
    {
        // Policy check: can user update this task?
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'sometimes|required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'sometimes|in:pending,in_progress,completed',
        ]);

        $task->update($validated);
        return response()->json($task->load(['project', 'assignee']));
    }

    /**
     * Update only the status of a task.
     * Staff can update status of their assigned tasks.
     */
    public function updateStatus(Request $request, Task $task)
    {
        // Policy check: can user update task status?
        $this->authorize('updateStatus', $task);

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update(['status' => $validated['status']]);
        return response()->json($task->load(['project', 'assignee']));
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task)
    {
        // Policy check: can user delete this task?
        $this->authorize('delete', $task);

        $task->delete();
        return response()->json(['message' => 'Task deleted successfully']);
    }
}
