<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #f8f9fa;
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            font-weight: 700;
        }

        .add-task-form {
            display: flex;
            gap: 10px;
            margin-bottom: 40px;
        }

        .task-input {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid #2c3e50;
            border-radius: 30px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s;
        }

        .task-input:focus {
            border-color: #27ae60;
            box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.1);
        }

        .add-btn {
            padding: 15px 40px;
            background-color: #f0f0f0;
            border: 2px solid #2c3e50;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            color: #2c3e50;
        }

        .add-btn:hover {
            background-color: #2c3e50;
            color: white;
        }

        .task-list {
            list-style: none;
        }

        .task-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            margin-bottom: 10px;
            background-color: white;
            border-bottom: 1px solid #e0e0e0;
            transition: all 0.3s;
        }

        .task-item.completed {
            background-color: #c8f7c5;
        }

        .task-item:hover {
            transform: translateX(5px);
        }

        .task-title {
            flex: 1;
            font-size: 18px;
            color: #2c3e50;
            font-weight: 500;
        }

        .task-item.completed .task-title {
            text-decoration: line-through;
            color: #7f8c8d;
        }

        .task-actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-complete {
            background-color: #d5dbdb;
            color: #27ae60;
        }

        .btn-complete:hover {
            background-color: #27ae60;
            color: white;
        }

        .btn-delete {
            background-color: #d5dbdb;
            color: #e74c3c;
        }

        .btn-delete:hover {
            background-color: #e74c3c;
            color: white;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
        }

        .empty-state p {
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Todo List</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('tasks.store') }}" method="POST" class="add-task-form">
            @csrf
            <input 
                type="text" 
                name="title" 
                class="task-input" 
                placeholder="Add Task" 
                required
                autofocus
            >
            <button type="submit" class="add-btn">Add</button>
        </form>

        <ul class="task-list">
            @forelse ($tasks as $task)
                <li class="task-item {{ $task->is_completed ? 'completed' : '' }}">
                    <span class="task-title">{{ $task->title }}</span>
                    <div class="task-actions">
                        <form action="{{ route('tasks.update', $task) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-action btn-complete" title="Complete">
                                ✓
                            </button>
                        </form>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" title="Delete" onclick="return confirm('Delete this task?')">
                                ✕
                            </button>
                        </form>
                    </div>
                </li>
            @empty
                <div class="empty-state">
                    <p>No tasks yet. Add one above!</p>
                </div>
            @endforelse
        </ul>
    </div>
</body>
</html>