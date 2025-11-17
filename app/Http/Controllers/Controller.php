<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Task Management API",
 *     version="1.0.0",
 *     description="REST API for task management with attachments",
 *     @OA\Contact(
 *         email="admin@example.com"
 *     )
 * )
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="API Server"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 * 
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *     @OA\Property(property="email_verified_at", type="string", format="datetime", nullable=true),
 *     @OA\Property(property="created_at", type="string", format="datetime"),
 *     @OA\Property(property="updated_at", type="string", format="datetime")
 * )
 * 
 * @OA\Schema(
 *     schema="Task",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="title", type="string", example="Complete project documentation"),
 *     @OA\Property(property="description", type="string", example="Write comprehensive API documentation"),
 *     @OA\Property(property="status", type="string", enum={"pending", "in_progress", "completed", "cancelled"}, example="pending"),
 *     @OA\Property(property="priority", type="string", enum={"low", "medium", "high", "urgent"}, example="medium"),
 *     @OA\Property(property="due_date", type="string", format="datetime", nullable=true),
 *     @OA\Property(property="assigned_to", type="integer", nullable=true),
 *     @OA\Property(property="created_by", type="integer"),
 *     @OA\Property(property="created_at", type="string", format="datetime"),
 *     @OA\Property(property="updated_at", type="string", format="datetime"),
 *     @OA\Property(property="user", ref="#/components/schemas/User"),
 *     @OA\Property(property="assignee", ref="#/components/schemas/User", nullable=true),
 *     @OA\Property(property="attachments", type="array", @OA\Items(ref="#/components/schemas/Attachment"))
 * )
 * 
 * @OA\Schema(
 *     schema="TaskRequest",
 *     type="object",
 *     required={"title", "description"},
 *     @OA\Property(property="title", type="string", example="Complete project documentation"),
 *     @OA\Property(property="description", type="string", example="Write comprehensive API documentation"),
 *     @OA\Property(property="status", type="string", enum={"pending", "in_progress", "completed", "cancelled"}, example="pending"),
 *     @OA\Property(property="priority", type="string", enum={"low", "medium", "high", "urgent"}, example="medium"),
 *     @OA\Property(property="due_date", type="string", format="datetime", nullable=true),
 *     @OA\Property(property="assigned_to", type="integer", nullable=true)
 * )
 * 
 * @OA\Schema(
 *     schema="Attachment",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="file_name", type="string", example="document.pdf"),
 *     @OA\Property(property="file_path", type="string", example="attachments/uuid-document.pdf"),
 *     @OA\Property(property="file_type", type="string", example="application/pdf"),
 *     @OA\Property(property="file_size", type="integer", example=1024576),
 *     @OA\Property(property="file_size_human", type="string", example="1.0 MB"),
 *     @OA\Property(property="file_extension", type="string", example="pdf"),
 *     @OA\Property(property="task_id", type="integer", example=1),
 *     @OA\Property(property="created_at", type="string", format="datetime"),
 *     @OA\Property(property="updated_at", type="string", format="datetime"),
 *     @OA\Property(property="uploader", ref="#/components/schemas/User"),
 *     @OA\Property(property="download_url", type="string", example="http://api.example.com/api/attachments/1/download"),
 *     @OA\Property(property="direct_url", type="string", example="https://bucket.s3.amazonaws.com/attachments/file.pdf"),
 *     @OA\Property(property="temporary_url", type="string", example="https://bucket.s3.amazonaws.com/attachments/file.pdf?signed")
 * )
 * 
 * @OA\Schema(
 *     schema="AuthResponse",
 *     type="object",
 *     @OA\Property(property="success", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Login successful!"),
 *     @OA\Property(
 *         property="data",
 *         type="object",
 *         @OA\Property(property="user", ref="#/components/schemas/User"),
 *         @OA\Property(property="token", type="string", example="1|abcd1234...")
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="SuccessResponse",
 *     type="object",
 *     @OA\Property(property="success", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Operation completed successfully!"),
 *     @OA\Property(property="data", type="object", nullable=true)
 * )
 * 
 * @OA\Schema(
 *     schema="TaskCollection",
 *     type="object",
 *     @OA\Property(property="success", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Tasks retrieved successfully!"),
 *     @OA\Property(
 *         property="data",
 *         type="object",
 *         @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Task")),
 *         @OA\Property(property="current_page", type="integer", example=1),
 *         @OA\Property(property="per_page", type="integer", example=15),
 *         @OA\Property(property="total", type="integer", example=100),
 *         @OA\Property(property="last_page", type="integer", example=7)
 *     )
 * )
 */
abstract class Controller
{
    //
}
