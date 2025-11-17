# Task Management REST API

A comprehensive task management system built with Laravel 12, featuring user authentication, task CRUD operations, file attachments, and complete Swagger API documentation.

## Features

### 🔐 Authentication
- User registration and login
- JWT token-based authentication using Laravel Sanctum
- Secure logout functionality
- User profile management

### 📝 Task Management
- **CRUD Operations**: Create, read, update, delete tasks
- **Status Management**: pending, in_progress, completed, cancelled
- **Priority Levels**: low, medium, high, urgent
- **Task Assignment**: Assign/unassign tasks to users
- **Due Dates**: Set and track task deadlines
- **Soft Delete**: Restore accidentally deleted tasks
- **Advanced Filtering**: Filter by status, priority, assignee, dates, and search

### 📎 File Attachments
- Upload files to tasks (images, documents, etc.)
- AWS S3 cloud storage integration
- Secure file download with temporary URLs
- File type validation and size limits
- Unified attachment handling (no image/document separation)

### 📊 Task Analytics
- Overdue tasks tracking
- User-specific task queries (my tasks, assigned to me)
- Task statistics and insights

### 📖 API Documentation
- Complete Swagger/OpenAPI documentation
- Interactive API explorer
- Comprehensive request/response examples
- Authentication workflow documentation

## Technology Stack

- **Framework**: Laravel 12
- **Authentication**: Laravel Sanctum
- **Database**: MySQL/PostgreSQL (configurable)
- **File Storage**: AWS S3
- **API Documentation**: Laravel Swagger (darkaonline/l5-swagger)
- **PHP Version**: 8.2+

## Installation

### Prerequisites
- PHP 8.2+
- Composer
- MySQL/PostgreSQL
- AWS S3 bucket (for file uploads)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd rest-api
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure environment variables**
   ```env
   # Database
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_management
   DB_USERNAME=your_username
   DB_PASSWORD=your_password

   # AWS S3 Configuration
   AWS_ACCESS_KEY_ID=your_access_key
   AWS_SECRET_ACCESS_KEY=your_secret_key
   AWS_DEFAULT_REGION=us-east-1
   AWS_BUCKET=your-bucket-name
   AWS_USE_PATH_STYLE_ENDPOINT=false

   # Sanctum Configuration
   SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1
   ```

5. **Database setup**
   ```bash
   php artisan migrate
   ```

6. **Generate Swagger documentation**
   ```bash
   php artisan l5-swagger:generate
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

## API Documentation

Access the interactive Swagger documentation at:
```
http://localhost:8000/api/documentation
```

### Authentication
All API endpoints (except registration and login) require authentication using Bearer tokens.

**Get Authentication Token:**
```bash
POST /api/auth/login
{
    "email": "user@example.com",
    "password": "password"
}
```

**Use Token in Requests:**
```bash
Authorization: Bearer {your-token}
```

## API Endpoints

### Authentication
- `POST /api/auth/register` - User registration
- `POST /api/auth/login` - User login
- `POST /api/auth/logout` - User logout
- `GET /api/auth/user` - Get authenticated user

### Tasks
- `GET /api/tasks` - Get all tasks with filtering
- `POST /api/tasks` - Create new task
- `GET /api/tasks/{id}` - Get specific task
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Soft delete task

### Task Management
- `PATCH /api/tasks/{id}/complete` - Mark as completed
- `PATCH /api/tasks/{id}/in-progress` - Mark as in progress
- `PATCH /api/tasks/{id}/pending` - Mark as pending
- `PATCH /api/tasks/{id}/cancel` - Cancel task
- `PATCH /api/tasks/{id}/assign` - Assign to user
- `PATCH /api/tasks/{id}/unassign` - Unassign from user
- `PATCH /api/tasks/{id}/restore` - Restore deleted task
- `DELETE /api/tasks/{id}/force` - Permanently delete

### Task Queries
- `GET /api/tasks-overdue` - Get overdue tasks
- `GET /api/my-tasks` - Get user's created tasks
- `GET /api/assigned-to-me` - Get assigned tasks

### Attachments
- `POST /api/tasks/{taskId}/attachments` - Upload file to task
- `GET /api/tasks/{taskId}/attachments` - Get task attachments
- `GET /api/attachments/{id}` - Get attachment details
- `GET /api/attachments/{id}/download` - Download file
- `DELETE /api/attachments/{id}` - Delete attachment

## Request/Response Examples

### Create Task
```bash
POST /api/tasks
Content-Type: application/json
Authorization: Bearer {token}

{
    "title": "Complete project documentation",
    "description": "Write comprehensive API documentation",
    "priority": "high",
    "status": "pending",
    "due_date": "2024-12-31T23:59:59Z",
    "assigned_to": 2
}
```

### Upload Attachment
```bash
POST /api/tasks/1/attachments
Content-Type: multipart/form-data
Authorization: Bearer {token}

file: [binary file data]
```

### Filter Tasks
```bash
GET /api/tasks?status=pending&priority=high&search=documentation&per_page=10
Authorization: Bearer {token}
```

## Database Schema

### Users Table
- `id`, `name`, `email`, `password`, `email_verified_at`, `timestamps`

### Tasks Table
- `id`, `title`, `description`, `status`, `priority`, `due_date`
- `created_by`, `assigned_to`, `timestamps`, `deleted_at`

### Attachments Table
- `id`, `task_id`, `uploaded_by`, `file_name`, `file_path`
- `file_type`, `file_size`, `timestamps`

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── TaskController.php
│   │   └── AttachmentController.php
│   ├── Requests/
│   ├── Resources/
│   └── Middleware/
├── Models/
│   ├── User.php
│   ├── Task.php
│   └── Attachment.php
├── Services/
│   ├── AuthService.php
│   ├── TaskService.php
│   └── AttachmentService.php
└── Helpers/
    └── ResponseHelper.php
```

## Security Features

- **Authentication**: Laravel Sanctum token-based auth
- **Authorization**: User-specific resource access
- **File Validation**: Secure file upload validation
- **SQL Injection Protection**: Eloquent ORM with parameter binding
- **CORS Configuration**: Proper cross-origin resource sharing
- **Rate Limiting**: API request throttling

## Testing

Run the test suite:
```bash
php artisan test
```

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For support and questions:
- Create an issue on GitHub
- Email: admin@example.com

---

Built with ❤️ using Laravel