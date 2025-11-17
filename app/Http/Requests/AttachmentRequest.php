<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AttachmentRequest extends FormRequest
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
        if ($this->isMethod('POST')) {
            return [
                'task_id' => [
                    'required',
                    'integer',
                    Rule::exists('tasks', 'id')->whereNull('deleted_at')
                ],
                'file' => [
                    'required',
                    'file',
                    'max:10240',
                    'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,jpg,jpeg,png,gif,webp,svg,zip,rar'
                ],
            ];
        }

        return [];
    }

    public function messages(): array
    {
        return [
            'task_id.required' => 'Task ID is required.',
            'task_id.exists' => 'The selected task does not exist.',
            'file.required' => 'Please select a file to upload.',
            'file.max' => 'File size cannot exceed 10MB.',
            'file.mimes' => 'Invalid file type. Allowed types: PDF, Word, Excel, PowerPoint, Text, Images, ZIP, RAR.',
        ];
    }

    public function prepareForValidation()
    {
        if (!$this->has('task_id') && $this->route('task')) {
            $this->merge([
                'task_id' => $this->route('task')->id
            ]);
        }

        if ($this->isMethod('POST')) {
            $this->merge([
                'uploaded_by' => Auth::id(),
            ]);
        }
    }

    protected function passedValidation()
    {
        if ($this->isMethod('POST') && $this->hasFile('file')) {
            $file = $this->file('file');
            
            $this->merge([
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }

    public function getValidatedFile()
    {
        return $this->file('file');
    }
}