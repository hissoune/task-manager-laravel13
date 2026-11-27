<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $this->authorize('viewAny', Task::class);

        $user = $request->user();

        $query = Task::query()
            ->with(['employee', 'supervisor']);

        if ($user->role === UserRole::EMPLOYEE) {
            $query->where('assigned_to', $user->id);
        }
        if ($user->role === UserRole::SUPERVISOR) {
            $query->where('created_by', $user->id);
        }

        $tasks = $query->latest()->paginate(15);

        return TaskResource::collection($tasks);
        
    }


   public function assign(Request $request, Task $task)
        {
            $this->authorize('assign', $task);
            

            $validated = $request->validate([
                'assigned_to' => ['required', 'exists:users,id'],
            ]);

            $task->update([
                'assigned_to' => $validated['assigned_to'],
            ]);
            $task->fresh()->load(['employee', 'supervisor']);
            

            return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
        }
   public function updateStatus(Request $request, Task $task)
        {
            $this->authorize('updateStatus', $task);
            

            $validated = $request->validate([
                'status' => ['required', Rule::in(['todo', 'in_progress', 'completed'])],
                'completion_summary' => [
                    'required_if:status,completed',
                    'string',
                    'min:10',
                ],
            ]);

            $task->update([
                'status' => $validated['status'],
                'completion_summary' => $validated['completion_summary'] ?? null,
            ]);

            $task->fresh()->load(['employee', 'supervisor']);

            return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
        }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {        
        
        $this->authorize('create', Task::class);

        $task = Task::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        $task->refresh()->load(['employee', 'supervisor']);
        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {               
        
         $this->authorize('view', $task);

        $task->load(['employee', 'supervisor']);

        return new TaskResource($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        $task->update($request->validated());

        $task->refresh()->load(['employee', 'supervisor']);

        return new TaskResource($task);

     }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();
        return response()->noContent();
    }
}
