<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/tasks",
     *     tags={"Tasks"},
     *     summary="Get all tasks with filtering",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="string", enum={"pending", "in_progress", "completed", "cancelled"})),
     *     @OA\Parameter(name="priority", in="query", @OA\Schema(type="string", enum={"low", "medium", "high", "urgent"})),
     *     @OA\Parameter(name="assigned_to", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="created_by", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="due_date_from", in="query", @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="due_date_to", in="query", @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="overdue", in="query", @OA\Schema(type="boolean")),
     *     @OA\Parameter(name="search", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer", default=15)),
     *     @OA\Parameter(name="include_attachments", in="query", @OA\Schema(type="boolean")),
     *     @OA\Response(
     *         response=200,
     *         description="Tasks retrieved successfully",
     *         @OA\JsonContent(ref="#/components/schemas/TaskCollection")
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'status', 'priority', 'assigned_to', 'created_by',
            'due_date_from', 'due_date_to', 'overdue', 'search'
        ]);

        $perPage = $request->get('per_page', 15);
        $relations = ['user', 'assignee'];

        if ($request->get('include_attachments')) {
            $relations[] = 'attachments';
        }

        $tasks = $this->taskService->getAll($filters, $relations, $perPage);

        return response_success(
            message: 'Tasks retrieved successfully!',
            data: TaskResource::collection($tasks)->response()->getData()
        );
    }

    /**
     * @OA\Post(
     *     path="/api/tasks",
     *     tags={"Tasks"},
     *     summary="Create a new task",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/TaskRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Task created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Task created successfully!"),
     *             @OA\Property(property="data", ref="#/components/schemas/Task")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Validation errors")
     * )
     */
    public function store(TaskRequest $request): JsonResponse
    {
        $task = $this->taskService->create($request->validated());
        $task->load(['user', 'assignee']);

        return response_success(
            message: 'Task created successfully!',
            data: new TaskResource($task)
        );
    }

    /**
     * @OA\Get(
     *     path="/api/tasks/{id}",
     *     tags={"Tasks"},
     *     summary="Get a specific task",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Task retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Task retrieved successfully!"),
     *             @OA\Property(property="data", ref="#/components/schemas/Task")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Task not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $task = $this->taskService->getById($id, ['user', 'assignee', 'attachments.uploader']);

        if (!$task) {
            return response_error('Task not found!', 404);
        }

        return response_success(
            message: 'Task retrieved successfully!',
            data: new TaskResource($task)
        );
    }

    /**
     * @OA\Put(
     *     path="/api/tasks/{id}",
     *     tags={"Tasks"},
     *     summary="Update a task",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/TaskRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Task updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Task updated successfully!"),
     *             @OA\Property(property="data", ref="#/components/schemas/Task")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Task not found"),
     *     @OA\Response(response=422, description="Validation errors")
     * )
     */
    public function update(TaskRequest $request, int $id): JsonResponse
    {
        $task = $this->taskService->update($id, $request->validated());

        if (!$task) {
            return response_error('Task not found!', 404);
        }

        $task->load(['user', 'assignee']);

        return response_success(
            message: 'Task updated successfully!',
            data: new TaskResource($task)
        );
    }

    /**
     * @OA\Delete(
     *     path="/api/tasks/{id}",
     *     tags={"Tasks"},
     *     summary="Soft delete a task",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Task deleted successfully",
     *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
     *     ),
     *     @OA\Response(response=404, description="Task not found")
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        $success = $this->taskService->delete($id);

        if (!$success) {
            return response_error('Task not found!', 404);
        }

        return response_success(message: 'Task deleted successfully!');
    }

    /**
     * @OA\Patch(
     *     path="/api/tasks/{id}/restore",
     *     tags={"Tasks"},
     *     summary="Restore a soft-deleted task",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Task restored successfully",
     *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
     *     ),
     *     @OA\Response(response=404, description="Task not found or not deleted")
     * )
     */
    public function restore(int $id): JsonResponse
    {
        $success = $this->taskService->restore($id);

        if (!$success) {
            return response_error('Task not found or not deleted!', 404);
        }

        return response_success(message: 'Task restored successfully!');
    }

    /**
     * @OA\Delete(
     *     path="/api/tasks/{id}/force",
     *     tags={"Tasks"},
     *     summary="Permanently delete a task",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Task permanently deleted",
     *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
     *     ),
     *     @OA\Response(response=404, description="Task not found")
     * )
     */
    public function forceDelete(int $id): JsonResponse
    {
        $success = $this->taskService->forceDelete($id);

        if (!$success) {
            return response_error('Task not found!', 404);
        }

        return response_success(message: 'Task permanently deleted!');
    }

    /**
     * @OA\Patch(
     *     path="/api/tasks/{id}/assign",
     *     tags={"Tasks"},
     *     summary="Assign task to a user",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"user_id"},
     *             @OA\Property(property="user_id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Task assigned successfully",
     *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
     *     ),
     *     @OA\Response(response=404, description="Task or user not found"),
     *     @OA\Response(response=422, description="Validation errors")
     * )
     */
    public function assign(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);

        $success = $this->taskService->assignTo($id, $request->user_id);

        if (!$success) {
            return response_error('Task or user not found!', 404);
        }

        return response_success(message: 'Task assigned successfully!');
    }

    /**
     * @OA\Patch(
     *     path="/api/tasks/{id}/unassign",
     *     tags={"Tasks"},
     *     summary="Unassign task from user",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Task unassigned successfully",
     *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
     *     ),
     *     @OA\Response(response=404, description="Task not found")
     * )
     */
    public function unassign(int $id): JsonResponse
    {
        $success = $this->taskService->unassign($id);

        if (!$success) {
            return response_error('Task not found!', 404);
        }

        return response_success(message: 'Task unassigned successfully!');
    }

    /**
     * @OA\Patch(
     *     path="/api/tasks/{id}/complete",
     *     tags={"Tasks"},
     *     summary="Mark task as completed",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Task marked as completed",
     *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
     *     ),
     *     @OA\Response(response=404, description="Task not found")
     * )
     */
    public function markCompleted(int $id): JsonResponse
    {
        $success = $this->taskService->markAsCompleted($id);

        if (!$success) {
            return response_error('Task not found!', 404);
        }

        return response_success(message: 'Task marked as completed!');
    }

    /**
     * @OA\Patch(
     *     path="/api/tasks/{id}/in-progress",
     *     tags={"Tasks"},
     *     summary="Mark task as in progress",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Task marked as in progress",
     *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
     *     ),
     *     @OA\Response(response=404, description="Task not found")
     * )
     */
    public function markInProgress(int $id): JsonResponse
    {
        $success = $this->taskService->markAsInProgress($id);

        if (!$success) {
            return response_error('Task not found!', 404);
        }

        return response_success(message: 'Task marked as in progress!');
    }

    /**
     * @OA\Patch(
     *     path="/api/tasks/{id}/pending",
     *     tags={"Tasks"},
     *     summary="Mark task as pending",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Task marked as pending",
     *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
     *     ),
     *     @OA\Response(response=404, description="Task not found")
     * )
     */
    public function markPending(int $id): JsonResponse
    {
        $success = $this->taskService->markAsPending($id);

        if (!$success) {
            return response_error('Task not found!', 404);
        }

        return response_success(message: 'Task marked as pending!');
    }

    /**
     * @OA\Patch(
     *     path="/api/tasks/{id}/cancel",
     *     tags={"Tasks"},
     *     summary="Cancel a task",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Task cancelled successfully",
     *         @OA\JsonContent(ref="#/components/schemas/SuccessResponse")
     *     ),
     *     @OA\Response(response=404, description="Task not found")
     * )
     */
    public function cancel(int $id): JsonResponse
    {
        $success = $this->taskService->cancel($id);

        if (!$success) {
            return response_error('Task not found!', 404);
        }

        return response_success(message: 'Task cancelled successfully!');
    }

    /**
     * @OA\Get(
     *     path="/api/tasks-overdue",
     *     tags={"Tasks"},
     *     summary="Get all overdue tasks",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Overdue tasks retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Overdue tasks retrieved successfully!"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Task"))
     *         )
     *     )
     * )
     */
    public function overdue(): JsonResponse
    {
        $tasks = $this->taskService->getOverdueTasks(['user', 'assignee']);

        return response_success(
            message: 'Overdue tasks retrieved successfully!',
            data: TaskResource::collection($tasks)
        );
    }

    /**
     * @OA\Get(
     *     path="/api/my-tasks",
     *     tags={"Tasks"},
     *     summary="Get tasks created by authenticated user",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Your tasks retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Your tasks retrieved successfully!"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Task"))
     *         )
     *     )
     * )
     */
    public function myTasks(): JsonResponse
    {
        $userId = Auth::id();
        $tasks = $this->taskService->getTasksByUser($userId, ['assignee', 'attachments']);

        return response_success(
            message: 'Your tasks retrieved successfully!',
            data: TaskResource::collection($tasks)
        );
    }

    /**
     * @OA\Get(
     *     path="/api/assigned-to-me",
     *     tags={"Tasks"},
     *     summary="Get tasks assigned to authenticated user",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Assigned tasks retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Assigned tasks retrieved successfully!"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Task"))
     *         )
     *     )
     * )
     */
    public function assignedToMe(): JsonResponse
    {
        $userId = Auth::id();
        $tasks = $this->taskService->getAssignedTasks($userId, ['user', 'attachments']);

        return response_success(
            message: 'Assigned tasks retrieved successfully!',
            data: TaskResource::collection($tasks)
        );
    }
}