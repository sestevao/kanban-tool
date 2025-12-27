<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBoardRequest;
use App\Http\Requests\UpdateBoardRequest;
use App\Models\Board;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BoardController extends Controller
{
    public function index()
    {
        return Inertia::render('Boards/Index', [
            'boards' => auth()->user()->boards()->latest()->get()
        ]);
    }

    public function store(StoreBoardRequest $request)
    {
        auth()->user()->boards()->create($request->validated());
        return redirect()->back();
    }

    public function show(Board $board)
    {
        if ($board->user_id !== auth()->id()) {
            abort(403);
        }

        $board->load(['columns.tasks']);
        
        return Inertia::render('Boards/Show', [
            'board' => $board
        ]);
    }

    public function update(UpdateBoardRequest $request, Board $board)
    {
        $board->update($request->validated());
        return redirect()->back();
    }

    public function destroy(Board $board)
    {
        if ($board->user_id !== auth()->id()) {
            abort(403);
        }
        $board->delete();
        return redirect()->route('boards.index');
    }
}
