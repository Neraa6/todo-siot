<div class="task-card {{ $task->status }}" draggable="true" 
     data-task-id="{{ $task->id }}" data-status="{{ $task->status }}">
    
    <!-- Header: Title + Edit/Delete -->
    <div class="flex justify-between items-start mb-2">
        <h4 class="font-medium text-gray-800 dark:text-white text-sm flex-1 mr-2">{{ $task->title }}</h4>
        <div class="flex gap-1">
            <button onclick="openEditModal({{ $task->id }})" 
                class="text-gray-400 hover:text-blue-500 transition" title="Edit">
                ✏️
            </button>
            <form action="{{ route('tasks.destroy', [$board, $task]) }}" method="POST" class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="text-gray-400 hover:text-red-500 transition" title="Delete" onclick="return confirm('Delete this task?')">
                    ✕
                </button>
            </form>
        </div>
    </div>
    
    <!-- Description -->
    @if($task->description)
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3 line-clamp-2">{{ $task->description }}</p>
    @endif
    
    <!-- Meta: Deadline & Assigned -->
    <div class="flex flex-wrap gap-2 mb-3">
        @if($task->deadline)
            <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded {{ 
                $task->deadline->isPast() && $task->status !== 'done' 
                    ? 'bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300' 
                    : 'bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300' 
            }}">
                📅 {{ $task->deadline->format('d M Y') }}
                @if($task->deadline->isPast() && $task->status !== 'done')
                    <span class="text-xs">(Overdue)</span>
                @endif
            </span>
        @endif
        
        @if($task->assigned_to)
            <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded bg-purple-100 dark:bg-purple-900 text-purple-700 dark:text-purple-300">
                👤 {{ $task->assigned_to }}
            </span>
        @endif
    </div>
    
    <!-- Progress Bar untuk task -->
@if($task->deadline)
    @php
        $today = \Carbon\Carbon::today();
        $deadline = \Carbon\Carbon::parse($task->deadline);
        $diffDays = $today->diffInDays($deadline, false);
        $isOverdue = $diffDays < 0 && $task->status !== 'done';
    @endphp
    
    <div class="mb-3">
        <div class="flex items-center gap-1 text-xs {{ $isOverdue ? 'text-red-600 font-medium' : 'text-gray-500 dark:text-gray-400' }}">
            <span>📅</span>
            <span>{{ $task->deadline->format('d M Y') }}</span>
            @if($isOverdue)
                <span class="bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 px-1.5 py-0.5 rounded text-[10px]">Overdue</span>
            @endif
        </div>
    </div>
@endif
    
    <!-- Quick Move Buttons -->
    <div class="flex gap-1 pt-3 border-t border-gray-100 dark:border-gray-600">
        @if($task->status !== 'todo')
            <form action="{{ route('tasks.move', [$board, $task]) }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="status" value="todo">
                <button type="submit" class="w-full text-xs py-1.5 bg-gray-100 dark:bg-gray-600 rounded hover:bg-gray-200 dark:hover:bg-gray-500 transition">← Todo</button>
            </form>
        @endif
        @if($task->status !== 'in-progress')
            <form action="{{ route('tasks.move', [$board, $task]) }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="status" value="in-progress">
                <button type="submit" class="w-full text-xs py-1.5 bg-yellow-100 dark:bg-yellow-900 rounded hover:bg-yellow-200 dark:hover:bg-yellow-800 transition">🔄</button>
            </form>
        @endif
        @if($task->status !== 'done')
            <form action="{{ route('tasks.move', [$board, $task]) }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="status" value="done">
                <button type="submit" class="w-full text-xs py-1.5 bg-green-100 dark:bg-green-900 rounded hover:bg-green-200 dark:hover:bg-green-800 transition">✓</button>
            </form>
        @endif
    </div>
</div>

<!-- Edit Modal -->
<dialog id="editModal-{{ $task->id }}" class="modal backdrop:bg-black/50 rounded-xl p-0 border-0">
    <form method="POST" action="{{ route('tasks.update', [$board, $task]) }}" class="p-5 w-full max-w-md bg-white dark:bg-gray-800 rounded-xl">
        @csrf
        @method('PATCH')
        
        <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Edit Task</h3>
        
        <div class="mb-3">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title *</label>
            <input type="text" name="title" value="{{ old('title', $task->title) }}" required 
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary">
        </div>
        
        <div class="mb-3">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
            <textarea name="description" rows="3"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary">{{ old('description', $task->description) }}</textarea>
        </div>
        
        <div class="mb-3">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deadline</label>
            <input type="date" name="deadline" value="{{ old('deadline', $task->deadline?->format('Y-m-d')) }}"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary">
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Assigned To</label>
            <input type="text" name="assigned_to" value="{{ old('assigned_to', $task->assigned_to) }}"
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary"
                placeholder="Person name">
        </div>
        
        <div class="flex gap-3 justify-end">
            <button type="button" onclick="document.getElementById('editModal-{{ $task->id }}').close()" 
                class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                Cancel
            </button>
            <button type="submit" 
                class="px-4 py-2 bg-primary text-white rounded-lg font-medium hover:opacity-90 transition">
                Save Changes
            </button>
        </div>
    </form>
</dialog>

<script>
function openEditModal(taskId) {
    document.getElementById('editModal-' + taskId).showModal();
}
</script>