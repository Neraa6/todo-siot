<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanban Boards</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.1);
        }
        .progress-bar {
            transition: width 0.5s ease;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 min-h-screen transition-colors">
    
    <!-- Navbar -->
    <nav class="gradient-bg text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">📋 Kanban Board</h1>
            <button id="themeToggle" class="p-2 rounded-lg hover:bg-white/20 transition">
                🌙
            </button>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white">My Boards</h2>
                <p class="text-gray-500 dark:text-gray-400">Manage your projects and tasks</p>
            </div>
            <button onclick="document.getElementById('createBoardModal').showModal()" 
                class="gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:opacity-90 transition shadow-lg">
                + New Board
            </button>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Boards Grid -->
        @if($boards->isEmpty())
            <div class="text-center py-20">
                <div class="text-6xl mb-4">📭</div>
                <h3 class="text-xl font-semibold text-gray-700 dark:text-gray-300">No boards yet</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6">Create your first board to get started!</p>
                <button onclick="document.getElementById('createBoardModal').showModal()" 
                    class="gradient-bg text-white px-6 py-2 rounded-lg font-medium">
                    Create Board
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($boards as $board)
                    @php $progress = $board->progress; @endphp
                    <a href="{{ route('boards.show', $board) }}" 
                        class="block bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm card-hover transition border border-gray-100 dark:border-gray-700">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white">{{ $board->title }}</h3>
                            <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 text-xs px-3 py-1 rounded-full">
                                {{ $progress['total'] }} tasks
                            </span>
                        </div>
                        
                        @if($board->description)
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-4 line-clamp-2">
                                {{ $board->description }}
                            </p>
                        @endif

                        <!-- Progress -->
                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600 dark:text-gray-400">Progress</span>
                                <span class="font-semibold text-gray-800 dark:text-white">{{ $progress['percentage'] }}%</span>
                            </div>
                            <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                <div class="h-full gradient-bg progress-bar rounded-full" 
                                    style="width: {{ $progress['percentage'] }}%"></div>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="flex gap-4 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">
                                ✅ {{ $progress['done'] }} Done
                            </span>
                            <span class="text-gray-500 dark:text-gray-400">
                                🔄 {{ $progress['in_progress'] }} In Progress
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Create Board Modal -->
    <dialog id="createBoardModal" class="modal backdrop:bg-black/50 rounded-2xl p-0 border-0">
        <form method="POST" action="{{ route('boards.store') }}" class="p-6 w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl">
            @csrf
            <h3 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Create New Board</h3>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Board Title *</label>
                <input type="text" name="title" required 
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                <textarea name="description" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"></textarea>
            </div>
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="document.getElementById('createBoardModal').close()" 
                    class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                    Cancel
                </button>
                <button type="submit" 
                    class="gradient-bg text-white px-6 py-2 rounded-lg font-medium hover:opacity-90 transition">
                    Create Board
                </button>
            </div>
        </form>
    </dialog>

    <!-- Dark Mode Script -->
    <script>
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        
        // Check saved theme
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
            themeToggle.textContent = '☀️';
        }
        
        themeToggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.theme = html.classList.contains('dark') ? 'dark' : 'light';
            themeToggle.textContent = html.classList.contains('dark') ? '☀️' : '🌙';
        });
    </script>
</body>
</html>