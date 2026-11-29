<?php

namespace App\Http\Controllers;

use App\Http\Requests\ColumnRequest;
use App\Models\Board;
use App\Models\Column;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ColumnController extends Controller
{
    /**
     * Store a new column on the board.
     */
    public function store(ColumnRequest $request, Board $board): RedirectResponse
    {
        $this->authorize('view', $board);

        $board->columns()->create([
            'name' => $request->string('name')->toString(),
            'position' => (int) $board->columns()->max('position') + 1,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kolom ditambahkan.']);

        return back();
    }

    /**
     * Rename the column.
     */
    public function update(ColumnRequest $request, Column $column): RedirectResponse
    {
        $this->authorize('view', $column->board);

        $column->update([
            'name' => $request->string('name')->toString(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Nama kolom diperbarui.']);

        return back();
    }

    /**
     * Delete the column and its cards.
     */
    public function destroy(Column $column): RedirectResponse
    {
        $this->authorize('view', $column->board);

        $column->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kolom dihapus.']);

        return back();
    }
}
