<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProjectController extends Controller
{
    /**
     * GET /projects
     * Display a listing of all projects, with optional search/filter/sort.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Project::query();

        // Bonus: Search by client name or project name
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                  ->orWhere('project_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Bonus: Filter by status
        if ($status = $request->query('status')) {
            if (in_array($status, Project::STATUSES)) {
                $query->where('status', $status);
            }
        }

        // Bonus: Filter by priority
        if ($priority = $request->query('priority')) {
            if (in_array($priority, Project::PRIORITIES)) {
                $query->where('priority', $priority);
            }
        }

        // Bonus: Sorting
        $sortBy        = $request->query('sort_by', 'created_at');
        $sortDirection = $request->query('sort_direction', 'desc');

        $allowedSorts = ['id', 'client_name', 'project_name', 'status', 'priority', 'start_date', 'due_date', 'created_at'];

        if (in_array($sortBy, $allowedSorts) && in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $projects = $query->get();

        return response()->json([
            'success' => true,
            'data'    => $projects,
            'meta'    => [
                'total'          => $projects->count(),
                'statuses'       => Project::STATUSES,
                'priorities'     => Project::PRIORITIES,
            ],
        ], 200);
    }

    /**
     * GET /projects/{id}
     * Display the specified project.
     */
    public function show(int $id): JsonResponse
    {
        $project = Project::find($id);

        if (! $project) {
            return response()->json([
                'success' => false,
                'message' => 'Project not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $project,
        ], 200);
    }

    /**
     * POST /projects
     * Store a newly created project.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'client_name'  => 'required|string|max:255',
                'project_name' => 'required|string|max:255',
                'description'  => 'nullable|string',
                'status'       => ['required', Rule::in(Project::STATUSES)],
                'priority'     => ['required', Rule::in(Project::PRIORITIES)],
                'start_date'   => 'nullable|date',
                'due_date'     => 'nullable|date|after_or_equal:start_date',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);
        }

        $project = Project::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project created successfully.',
            'data'    => $project,
        ], 201);
    }

    /**
     * PUT /projects/{id}
     * Update the specified project.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $project = Project::find($id);

        if (! $project) {
            return response()->json([
                'success' => false,
                'message' => 'Project not found.',
            ], 404);
        }

        try {
            $validated = $request->validate([
                'client_name'  => 'required|string|max:255',
                'project_name' => 'required|string|max:255',
                'description'  => 'nullable|string',
                'status'       => ['required', Rule::in(Project::STATUSES)],
                'priority'     => ['required', Rule::in(Project::PRIORITIES)],
                'start_date'   => 'nullable|date',
                'due_date'     => 'nullable|date|after_or_equal:start_date',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);
        }

        $project->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project updated successfully.',
            'data'    => $project->fresh(),
        ], 200);
    }

    /**
     * DELETE /projects/{id}
     * Remove the specified project.
     */
    public function destroy(int $id): JsonResponse
    {
        $project = Project::find($id);

        if (! $project) {
            return response()->json([
                'success' => false,
                'message' => 'Project not found.',
            ], 404);
        }

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project deleted successfully.',
        ], 200);
    }
}
