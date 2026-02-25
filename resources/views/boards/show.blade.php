<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $board->title }} - Kanban</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1',
                        secondary: '#8b5cf6',
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .column-bg { @apply bg-gray-100 dark:bg-gray-800 rounded-2xl p-4 min-h-[500px]; }
        .task-card { @apply bg-white dark:bg-gray-700 rounded-xl p-4 shadow-sm mb-3 cursor-grab active:cursor-grabbing hover:shadow-md transition; }
        .task-card.completed { @apply border-l-4 border-green-500; }
        .task-card.in-progress { @apply border-l-4 border-yellow-500; }
        .task-card.todo { @apply border-l-4 border-gray-400; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 min-h-screen transition-colors">
    
    <!-- Navbar -->
    <nav class="gradient-bg text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('boards.index') }}" class="hover:opacity-80 transition">← Back</a>
                <h1 class="text-xl font-bold">{{ $board->title }}</h1>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="openAddTaskModal()" 
                    class="bg-white text-primary px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition shadow-md flex items-center gap-2">
                    <span>+</span> Add Task
                </button>
                <button id="themeToggle" class="p-2 rounded-lg hover:bg-white/20 transition">🌙</button>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-6">
        
        <!-- Progress Bar -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 mb-6 shadow-sm">
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Overall Progress</span>
                <span class="text-sm font-bold text-gray-800 dark:text-white">{{ $progress['percentage'] }}%</span>
            </div>
            <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full gradient-bg rounded-full transition-all duration-500" 
                    style="width: {{ $progress['percentage'] }}%"></div>
            </div>
            <div class="flex gap-6 mt-3 text-sm">
                <span class="text-gray-500 dark:text-gray-400">📋 {{ $progress['todo'] }} To Do</span>
                <span class="text-gray-500 dark:text-gray-400">🔄 {{ $progress['in_progress'] }} In Progress</span>
                <span class="text-green-600 dark:text-green-400">✅ {{ $progress['done'] }} Done</span>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Kanban Columns -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- To Do Column -->
            <div class="column-bg">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-gray-400"></span>
                        To Do
                    </h3>
                    <span class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs px-2 py-1 rounded-full">
                        {{ $board->tasks->where('status', 'todo')->count() }}
                    </span>
                </div>

                <!-- Tasks List - NO ADD FORM -->
                @foreach($board->tasks->where('status', 'todo') as $task)
                    @include('boards.partials.task-card', ['task' => $task, 'board' => $board])
                @endforeach
                
                @if($board->tasks->where('status', 'todo')->isEmpty())
                    <div class="text-center py-8 text-gray-400 dark:text-gray-500 text-sm">
                        No tasks yet
                    </div>
                @endif
            </div>

            <!-- In Progress Column -->
            <div class="column-bg">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                        In Progress
                    </h3>
                    <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-300 text-xs px-2 py-1 rounded-full">
                        {{ $board->tasks->where('status', 'in-progress')->count() }}
                    </span>
                </div>

                <!-- Tasks List - NO ADD FORM -->
                @foreach($board->tasks->where('status', 'in-progress') as $task)
                    @include('boards.partials.task-card', ['task' => $task, 'board' => $board])
                @endforeach
                
                @if($board->tasks->where('status', 'in-progress')->isEmpty())
                    <div class="text-center py-8 text-gray-400 dark:text-gray-500 text-sm">
                        No tasks in progress
                    </div>
                @endif
            </div>

            <!-- Done Column -->
            <div class="column-bg">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-green-500"></span>
                        Done
                    </h3>
                    <span class="bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 text-xs px-2 py-1 rounded-full">
                        {{ $board->tasks->where('status', 'done')->count() }}
                    </span>
                </div>

                <!-- Tasks List - NO ADD FORM -->
                @foreach($board->tasks->where('status', 'done') as $task)
                    @include('boards.partials.task-card', ['task' => $task, 'board' => $board])
                @endforeach
                
                @if($board->tasks->where('status', 'done')->isEmpty())
                    <div class="text-center py-8 text-gray-400 dark:text-gray-500 text-sm">
                        No completed tasks
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Add Task Modal (GLOBAL - SATU SAJA) -->
    <dialog id="addTaskModal" class="modal backdrop:bg-black/50 rounded-xl p-0 border-0">
        <form method="POST" action="{{ route('tasks.store', $board) }}" class="p-5 w-full max-w-md bg-white dark:bg-gray-800 rounded-xl">
            @csrf
            
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Add New Task</h3>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title *</label>
                <input type="text" name="title" required 
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary">
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                <textarea name="description" rows="3"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary"></textarea>
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Initial Status *</label>
                <select name="status" required
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary">
                    <option value="todo">📋 To Do</option>
                    <option value="in-progress">🔄 In Progress</option>
                    <option value="done">✅ Done</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deadline</label>
                <input type="date" name="deadline"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Assigned To</label>
                <input type="text" name="assigned_to"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary"
                    placeholder="Person name">
            </div>
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeAddTaskModal()" 
                    class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                    Cancel
                </button>
                <button type="submit" 
                    class="px-4 py-2 bg-primary text-white rounded-lg font-medium hover:opacity-90 transition">
                    Add Task
                </button>
            </div>
        </form>
    </dialog>

    <!-- Scripts -->
    <script>
        // Add Task Modal Functions
        function openAddTaskModal() {
            document.getElementById('addTaskModal').showModal();
        }
        
        function closeAddTaskModal() {
            document.getElementById('addTaskModal').close();
        }

        // Dark Mode
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
            themeToggle.textContent = '☀️';
        }
        themeToggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.theme = html.classList.contains('dark') ? 'dark' : 'light';
            themeToggle.textContent = html.classList.contains('dark') ? '☀️' : '🌙';
        });

        // AJAX for Move Task (Optional - biar smooth)
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form[action*="/move"]').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    const actionUrl = this.action;
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalContent = submitBtn.innerHTML;
                    submitBtn.innerHTML = '⏳';
                    submitBtn.disabled = true;
                    
                    fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify(Object.fromEntries(formData))
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            alert('Failed to move task');
                            submitBtn.innerHTML = originalContent;
                            submitBtn.disabled = false;
                        }
                    })
                    .catch(error => {
                        this.submit(); // Fallback ke form submit biasa
                    });
                });
            });
        });
    </script>
</body>
</html>