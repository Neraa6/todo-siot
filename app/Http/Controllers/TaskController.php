<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Board;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request, Board $board)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|max:1000',
            'status' => 'in:todo,in-progress,done',
            'deadline' => 'nullable|date',
            'assigned_to' => 'nullable|max:255',
        ]);

        $task = $board->tasks()->create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'todo',
            'deadline' => $request->deadline,
            'assigned_to' => $request->assigned_to,
        ]);

        return redirect()->back()->with('success', 'Task created successfully!');
    }

    public function update(Request $request, Board $board, Task $task)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|max:1000',
            'status' => 'in:todo,in-progress,done',
            'deadline' => 'nullable|date',
            'assigned_to' => 'nullable|max:255',
        ]);

        $task->update($request->only([
            'title', 'description', 'status', 'deadline', 'assigned_to'
        ]));

        return redirect()->back()->with('success', 'Task updated successfully!');
    }

    public function destroy(Board $board, Task $task)
    {
        $task->delete();
        return redirect()->back()->with('success', 'Task deleted successfully!');
    }

public function moveStatus(Request $request, Board $board, Task $task)
{
    $request->validate([
        'status' => 'required|in:todo,in-progress,done',
    ]);

    $task->update(['status' => $request->status]);

    // Redirect back instead of JSON
    return redirect()->back()->with('success', 'Task moved to ' . $request->status);
}
}