<?php

namespace App\Http\Controllers;

use App\Models\Board;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::withCount('tasks')->latest()->get();
        return view('boards.index', compact('boards'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|max:500',
        ]);

        $board = Board::create($request->only(['title', 'description']));

        return redirect()->back()->with('success', 'Board created successfully!');
    }

    public function show(Board $board)
    {
        $board->load('tasks');
        $progress = $board->progress;
        
        return view('boards.show', compact('board', 'progress'));
    }

    public function destroy(Board $board)
    {
        $board->delete();
        return redirect()->route('boards.index')->with('success', 'Board deleted successfully!');
    }
}