<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function getById(int $id, array $relations = []): ?Task
    {
        $query = Task::query();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->find($id);
    }

    public function getAll(array $filters = [], array $relations = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Task::query();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        $this->applyFilters($query, $filters);
        
        $this->applyUserFiltering($query);
        
        $query->orderBy('created_at', 'desc');
        
        return $query->paginate($perPage);
    }

    public function update(int $id, array $data): ?Task
    {
        $task = Task::find($id);
        
        if (!$task) {
            return null;
        }
        
        $task->update($data);
        return $task->refresh();
    }

    public function delete(int $id): bool
    {
        $task = Task::find($id);
        
        if (!$task) {
            return false;
        }
        
        return $task->delete();
    }

    public function forceDelete(int $id): bool
    {
        $task = Task::withTrashed()->find($id);
        
        if (!$task) {
            return false;
        }
        
        return $task->forceDelete();
    }

    public function restore(int $id): bool
    {
        $task = Task::withTrashed()->find($id);
        
        if (!$task || !$task->trashed()) {
            return false;
        }
        
        return $task->restore();
    }

    public function assignTo(int $taskId, int $userId): bool
    {
        $task = Task::find($taskId);
        $user = User::find($userId);
        
        if (!$task || !$user) {
            return false;
        }
        
        return $task->assignTo($userId);
    }

    public function unassign(int $taskId): bool
    {
        $task = Task::find($taskId);
        
        if (!$task) {
            return false;
        }
        
        return $task->unassign();
    }

    public function markAsCompleted(int $taskId): bool
    {
        $task = Task::find($taskId);
        
        if (!$task) {
            return false;
        }
        
        $task->markAsCompleted();
        return true;
    }

    public function markAsInProgress(int $taskId): bool
    {
        $task = Task::find($taskId);
        
        if (!$task) {
            return false;
        }
        
        $task->markAsInProgress();
        return true;
    }

    public function markAsPending(int $taskId): bool
    {
        $task = Task::find($taskId);
        
        if (!$task) {
            return false;
        }
        
        $task->markAsPending();
        return true;
    }

    public function cancel(int $taskId): bool
    {
        $task = Task::find($taskId);
        
        if (!$task) {
            return false;
        }
        
        $task->cancel();
        return true;
    }

    public function getOverdueTasks(array $relations = []): Collection
    {
        $query = Task::query();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->overdue()->get();
    }

    public function getTasksByStatus(string $status, array $relations = []): Collection
    {
        $query = Task::query();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        $this->applyUserFiltering($query);
        
        return $query->where('status', $status)->get();
    }

    public function getTasksByUser(int $userId, array $relations = []): Collection
    {
        $query = Task::query();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->where('user_id', $userId)->get();
    }

    public function getAssignedTasks(int $userId, array $relations = []): Collection
    {
        $query = Task::query();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->where('assigned_to', $userId)->get();
    }

    protected function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        
        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }
        
        if (!empty($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }
        
        if (!empty($filters['created_by'])) {
            $query->where('user_id', $filters['created_by']);
        }
        
        if (!empty($filters['due_date_from'])) {
            $query->whereDate('due_date', '>=', $filters['due_date_from']);
        }
        
        if (!empty($filters['due_date_to'])) {
            $query->whereDate('due_date', '<=', $filters['due_date_to']);
        }
        
        if (isset($filters['overdue']) && $filters['overdue']) {
            $query->overdue();
        }
        
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
    }

    protected function applyUserFiltering(Builder $query): void
    {
        $user = Auth::user();
        
        if (!$user) {
            return;
        }
        
        $query->where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('assigned_to', $user->id);
        });
    }
}