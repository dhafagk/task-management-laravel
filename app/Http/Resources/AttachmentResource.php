<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AttachmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'file_name' => $this->file_name,
            'file_path' => $this->file_path,
            'file_type' => $this->file_type,
            'file_size' => $this->file_size,
            'file_size_human' => $this->file_size_human,
            'file_extension' => $this->getFileExtensionAttribute(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            
            'task_id' => $this->task_id,
            'uploader' => new UserResource($this->whenLoaded('uploader')),
            
            // S3 URLs
            'download_url' => route('attachments.download', $this->id),
            'direct_url' => Storage::disk('s3')->url($this->file_path),
            'temporary_url' => Storage::disk('s3')->temporaryUrl($this->file_path, now()->addHour()),
        ];
    }
}