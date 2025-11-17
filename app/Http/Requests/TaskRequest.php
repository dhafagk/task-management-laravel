<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (!Auth::check()) {
            return false;
        }

        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['nullable', 'string', Rule::in(Task::getStatuses())],
            'priority' => ['nullable', 'string', Rule::in(Task::getPriorities())],
            'due_date' => 'nullable|date|after_or_equal:today',
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
            ],
        ];

        if ($this->isMethod('POST')) {
            $rules['status'] = ['nullable', 'string', Rule::in([Task::STATUS_PENDING, Task::STATUS_IN_PROGRESS])];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required.',
            'title.max' => 'Task title cannot exceed 255 characters.',
            'status.in' => 'Invalid status. Valid statuses are: ' . implode(', ', Task::getStatuses()),
            'priority.in' => 'Invalid priority. Valid priorities are: ' . implode(', ', Task::getPriorities()),
            'due_date.after_or_equal' => 'Due date cannot be in the past.',
            'assigned_to.exists' => 'The selected user does not exist.',
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'user_id' => Auth::id(),
        ]);

        if (!$this->has('status')) {
            $this->merge([
                'status' => Task::STATUS_PENDING,
            ]);
        }

        if (!$this->has('priority')) {
            $this->merge([
                'priority' => Task::PRIORITY_MEDIUM,
            ]);
        }
    }

    protected function passedValidation()
    {
        $this->merge([
            'completed_at' => $this->status === Task::STATUS_COMPLETED ? now() : null,
        ]);
    }
}