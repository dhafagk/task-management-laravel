<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentService
{
    public function uploadToTask(int $taskId, UploadedFile $file, int $uploadedBy): ?Attachment
    {
        $task = Task::find($taskId);
        
        if (!$task) {
            return null;
        }

        $filename = $this->generateUniqueFilename($file);
        
        // Store file on S3
        $path = $file->storeAs('attachments', $filename, 's3');
        
        if (!$path) {
            return null;
        }

        return Attachment::create([
            'task_id' => $taskId,
            'uploaded_by' => $uploadedBy,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }

    public function getTaskAttachments(int $taskId, array $relations = []): Collection
    {
        $query = Attachment::where('task_id', $taskId);
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getById(int $id, array $relations = []): ?Attachment
    {
        $query = Attachment::query();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->find($id);
    }

    public function delete(int $id): bool
    {
        $attachment = Attachment::find($id);
        
        if (!$attachment) {
            return false;
        }

        // Delete file from storage
        $this->deleteFileFromStorage($attachment->file_path);
        
        // Delete database record
        return $attachment->delete();
    }

    public function getDownloadUrl(int $id): ?string
    {
        $attachment = Attachment::find($id);
        
        if (!$attachment || !Storage::disk('s3')->exists($attachment->file_path)) {
            return null;
        }
        
        return Storage::disk('s3')->temporaryUrl($attachment->file_path, now()->addHour());
    }

    public function getDownloadResponse(int $id)
    {
        $attachment = Attachment::find($id);
        
        if (!$attachment || !Storage::disk('s3')->exists($attachment->file_path)) {
            return null;
        }

        $downloadUrl = Storage::disk('s3')->temporaryUrl($attachment->file_path, now()->addHour());
        
        return redirect($downloadUrl);
    }

    public function getUserAttachments(int $userId, array $relations = []): Collection
    {
        $query = Attachment::where('uploaded_by', $userId);
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getAttachmentsByFileType(string $fileType, array $relations = []): Collection
    {
        $query = Attachment::where('file_type', $fileType);
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->get();
    }


    public function getTotalSizeForTask(int $taskId): int
    {
        return Attachment::where('task_id', $taskId)
            ->sum('file_size');
    }

    public function getTotalSizeForUser(int $userId): int
    {
        return Attachment::where('uploaded_by', $userId)
            ->sum('file_size');
    }

    public function getStorageStatistics(): array
    {
        return [
            'total_attachments' => Attachment::count(),
            'total_size_bytes' => Attachment::sum('file_size'),
            'total_size_mb' => round(Attachment::sum('file_size') / (1024 * 1024), 2),
            'by_type' => Attachment::selectRaw('file_type, COUNT(*) as count, SUM(file_size) as total_size')
                ->groupBy('file_type')
                ->get()
                ->map(function ($item) {
                    return [
                        'type' => $item->file_type,
                        'count' => $item->count,
                        'size_bytes' => $item->total_size,
                        'size_mb' => round($item->total_size / (1024 * 1024), 2),
                    ];
                })
        ];
    }

    public function cleanup(): array
    {
        $orphanedFiles = [];
        $deletedCount = 0;

        // Find attachments where the file doesn't exist on S3
        $attachments = Attachment::all();
        
        foreach ($attachments as $attachment) {
            if (!Storage::disk('s3')->exists($attachment->file_path)) {
                $orphanedFiles[] = $attachment->file_name;
                $attachment->delete();
                $deletedCount++;
            }
        }

        return [
            'orphaned_files_removed' => $orphanedFiles,
            'deleted_count' => $deletedCount
        ];
    }

    protected function generateUniqueFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $basename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        
        // Sanitize filename
        $basename = Str::slug($basename);
        
        return $basename . '_' . time() . '_' . Str::random(8) . '.' . $extension;
    }

    protected function deleteFileFromStorage(string $filePath): bool
    {
        if (Storage::disk('s3')->exists($filePath)) {
            return Storage::disk('s3')->delete($filePath);
        }
        
        return true;
    }
}