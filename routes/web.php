<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '
    <!DOCTYPE html>
    <html>
    <head>
        <title>Task Management API</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 40px; }
            h1 { color: #333; }
            .endpoint { background: #f4f4f4; padding: 10px; margin: 10px 0; border-radius: 5px; }
            code { background: #eaeaea; padding: 2px 5px; border-radius: 3px; }
        </style>
    </head>
    <body>
        <h1>✅ Task Management API is Running!</h1>
        <p>API Endpoints:</p>
        <div class="endpoint">
            <strong>GET</strong> <code>/api/health</code> - API health check
        </div>
        <div class="endpoint">
            <strong>GET</strong> <code>/api/tasks</code> - Get all tasks
        </div>
        <div class="endpoint">
            <strong>POST</strong> <code>/api/tasks</code> - Create new task
        </div>
        <div class="endpoint">
            <strong>GET</strong> <code>/api/tasks/{id}</code> - Get task by ID
        </div>
        <div class="endpoint">
            <strong>PUT</strong> <code>/api/tasks/{id}</code> - Update task
        </div>
        <div class="endpoint">
            <strong>DELETE</strong> <code>/api/tasks/{id}</code> - Delete task
        </div>
        
        <h3>Test with curl:</h3>
        <pre>
# Get all tasks
curl http://localhost:8000/api/tasks

# Create task
curl -X POST http://localhost:8000/api/tasks \\
  -H "Content-Type: application/json" \\
  -d \'{"title": "New Task", "description": "Task description"}\'

# Get task by ID
curl http://localhost:8000/api/tasks/1

# Update task
curl -X PUT http://localhost:8000/api/tasks/1 \\
  -H "Content-Type: application/json" \\
  -d \'{"title": "Updated Title"}\'

# Delete task
curl -X DELETE http://localhost:8000/api/tasks/1
        </pre>
    </body>
    </html>
    ';
});
