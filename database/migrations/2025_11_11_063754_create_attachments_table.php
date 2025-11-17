<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->foreignId('task_id')
                ->constrained('tasks')
                ->onDelete('cascade'); // Delete attachments when task deleted
            
            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->onDelete('restrict'); // Prevent user deletion if they have attachments
            
            // File details
            $table->string('file_name');
            $table->string('file_path', 500);
            $table->string('file_type', 100); // MIME type
            $table->unsignedBigInteger('file_size'); // Size in bytes
            
            $table->timestamps(); // created_at, updated_at
            
            // Indexes
            $table->index('task_id');
            $table->index('uploaded_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};