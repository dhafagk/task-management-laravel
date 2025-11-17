<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachmentRequest;
use App\Http\Resources\AttachmentResource;
use App\Services\AttachmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AttachmentController extends Controller
{
    public function __construct(
        protected AttachmentService $attachmentService
    ) {}

    /**
     * @OA\Post(
     *     path="/api/tasks/{taskId}/attachments",
     *     tags={"Attachments"},
     *     summary="Upload file to task",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="taskId", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="file", type="string", format="binary", description="File to upload")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="File uploaded successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="File uploaded successfully!"),
     *             @OA\Property(property="data", ref="#/components/schemas/Attachment")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Validation errors"),
     *     @OA\Response(response=500, description="Upload failed")
     * )
     */
    public function uploadToTask(AttachmentRequest $request, int $taskId): JsonResponse
    {
        $file = $request->getValidatedFile();
        
        $attachment = $this->attachmentService->uploadToTask(
            $taskId,
            $file,
            Auth::id()
        );

        if (!$attachment) {
            return response_error('Failed to upload file!', 500);
        }

        $attachment->load(['task', 'uploader']);

        return response_success(
            message: 'File uploaded successfully!',
            data: new AttachmentResource($attachment)
        );
    }

    /**
     * @OA\Get(
     *     path="/api/tasks/{taskId}/attachments",
     *     tags={"Attachments"},
     *     summary="Get all attachments for a task",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="taskId", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Task attachments retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Task attachments retrieved successfully!"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Attachment"))
     *         )
     *     )
     * )
     */
    public function getTaskAttachments(int $taskId): JsonResponse
    {
        $attachments = $this->attachmentService->getTaskAttachments(
            $taskId,
            ['uploader']
        );

        return response_success(
            message: 'Task attachments retrieved successfully!',
            data: AttachmentResource::collection($attachments)
        );
    }

    public function download(int $id)
    {
        $downloadResponse = $this->attachmentService->getDownloadResponse($id);

        if (!$downloadResponse) {
            return response_error('File not found!', 404);
        }

        return $downloadResponse;
    }

    public function destroy(int $id): JsonResponse
    {
        $success = $this->attachmentService->delete($id);

        if (!$success) {
            return response_error('Attachment not found!', 404);
        }

        return response_success(message: 'Attachment deleted successfully!');
    }

    public function show(int $id): JsonResponse
    {
        $attachment = $this->attachmentService->getById($id, ['task', 'uploader']);

        if (!$attachment) {
            return response_error('Attachment not found!', 404);
        }

        return response_success(
            message: 'Attachment retrieved successfully!',
            data: new AttachmentResource($attachment)
        );
    }
}