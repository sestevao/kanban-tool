<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreColumnRequest;
use App\Http\Requests\UpdateColumnRequest;
use App\Models\Board;
use App\Models\Column;
use Illuminate\Http\Request;

class ColumnController extends Controller
{
    public function store(StoreColumnRequest $request, Board $board)
    {
        $board->columns()->create([
            'name' => $request->name,
            'position' => $board->columns()->count()
        ]);
        
        return redirect()->back();
    }

    public function update(UpdateColumnRequest $request, Column $column)
    {
        $column->update($request->validated());
        return redirect()->back();
    }

    public function destroy(Column $column)
    {
        if ($column->board->user_id !== auth()->id()) {
            abort(403);
        }
        $column->delete();
        return redirect()->back();
    }
}
