<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     * Users only see projects they're authorized to view.
     */
    public function index()
    {
        $this->authorize('viewAny', Project::class);

        $user = auth()->user();
        
        // Admin sees all projects
        if ($user->hasRole('admin')) {
            $projects = Project::with(['creator', 'tasks'])->get();
        }
        // Manager sees their own projects
        elseif ($user->hasRole('manager')) {
            $projects = Project::with(['creator', 'tasks'])
                ->where('created_by', $user->id)
                ->get();
        }
        // Staff sees projects where they have assigned tasks
        else {
            $projects = Project::with(['creator', 'tasks'])
                ->whereHas('tasks', fn($q) => $q->where('assigned_to', $user->id))
                ->get();
        }

        return response()->json($projects);
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Project::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Automatically set created_by to current user
        $validated['created_by'] = auth()->id();

        $project = Project::create($validated);
        return response()->json($project->load('creator'), 201);
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        // Policy check: can user view this specific project?
        $this->authorize('view', $project);

        return response()->json($project->load(['creator', 'tasks.assignee']));
    }

    /**
     * Update the specified project.
     */
    public function update(Request $request, Project $project)
    {
        // Policy check: can user update this project?
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project->update($validated);
        return response()->json($project->load('creator'));
    }

    /**
     * Remove the specified project.
     */
    public function destroy(Project $project)
    {
        // Policy check: can user delete this project?
        $this->authorize('delete', $project);

        $project->delete();
        return response()->json(['message' => 'Project deleted successfully']);
    }
}
