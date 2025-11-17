<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
    });

    // Task routes
    Route::apiResource('tasks', TaskController::class);
    
    // Additional task routes
    Route::prefix('tasks')->group(function () {
        // Status management
        Route::patch('/{id}/complete', [TaskController::class, 'markCompleted']);
        Route::patch('/{id}/in-progress', [TaskController::class, 'markInProgress']);
        Route::patch('/{id}/pending', [TaskController::class, 'markPending']);
        Route::patch('/{id}/cancel', [TaskController::class, 'cancel']);
        
        // Assignment
        Route::patch('/{id}/assign', [TaskController::class, 'assign']);
        Route::patch('/{id}/unassign', [TaskController::class, 'unassign']);
        
        // Soft delete management
        Route::patch('/{id}/restore', [TaskController::class, 'restore']);
        Route::delete('/{id}/force', [TaskController::class, 'forceDelete']);
    });
    
    // Specialized task queries
    Route::get('tasks-overdue', [TaskController::class, 'overdue']);
    // Route::get('tasks-statistics', [TaskController::class, 'statistics']);
    Route::get('my-tasks', [TaskController::class, 'myTasks']);
    Route::get('assigned-to-me', [TaskController::class, 'assignedToMe']);

    // Attachment routes
    // Task-specific attachment routes
    Route::prefix('tasks/{taskId}/attachments')->group(function () {
        Route::post('/', [AttachmentController::class, 'uploadToTask']);
        Route::get('/', [AttachmentController::class, 'getTaskAttachments']);
        Route::get('/storage-size', [AttachmentController::class, 'getTaskStorageSize']);
    });

    // Direct attachment operations
    Route::prefix('attachments')->group(function () {
        Route::get('/{id}', [AttachmentController::class, 'show']);
        Route::get('/{id}/download', [AttachmentController::class, 'download']);
        Route::delete('/{id}', [AttachmentController::class, 'destroy']);
    });
});