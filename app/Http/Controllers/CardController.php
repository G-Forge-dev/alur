<?php

namespace App\Http\Controllers;

use App\Http\Requests\CardRequest;
use App\Http\Requests\MoveCardRequest;
use App\Models\Card;
use App\Models\Column;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CardController extends Controller
{
    /**
     * Store a new card in the column.
     */
    public function store(CardRequest $request, Column $column): RedirectResponse
    {
        $this->authorize('view', $column->board);

        $column->cards()->create([
            'title' => $request->string('title')->toString(),
            'description' => $request->input('description'),
            'deadline' => $request->input('deadline'),
            'position' => (int) $column->cards()->max('position') + 1,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kartu ditambahkan.']);

        return back();
    }

    /**
     * Update the card.
     */
    public function update(CardRequest $request, Card $card): RedirectResponse
    {
        $this->authorize('view', $card->column->board);

        $card->update([
            'title' => $request->string('title')->toString(),
            'description' => $request->input('description'),
            'deadline' => $request->input('deadline'),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kartu diperbarui.']);

        return back();
    }

    /**
     * Move the card to another column and position.
     */
    public function move(MoveCardRequest $request, Card $card): RedirectResponse
    {
        $this->authorize('view', $card->column->board);

        $target = Column::query()->findOrFail($request->integer('column_id'));

        DB::transaction(function () use ($card, $request, $target): void {
            $sourceId = $card->column_id;

            $targetCards = $target->cards()
                ->whereKeyNot($card->id)
                ->orderBy('position')
                ->get()
                ->values();

            $position = max(0, min($request->integer('position'), $targetCards->count()));
            $targetCards->splice($position, 0, [$card]);

            foreach ($targetCards as $index => $item) {
                $item->update([
                    'column_id' => $target->id,
                    'position' => $index,
                ]);
            }

            if ($sourceId !== $target->id) {
                $sourceCards = Card::query()
                    ->where('column_id', $sourceId)
                    ->whereKeyNot($card->id)
                    ->orderBy('position')
                    ->get();

                foreach ($sourceCards as $index => $item) {
                    $item->update(['position' => $index]);
                }
            }
        });

        return back();
    }

    /**
     * Delete the card and its comments.
     */
    public function destroy(Card $card): RedirectResponse
    {
        $this->authorize('view', $card->column->board);

        $card->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kartu dihapus.']);

        return back();
    }
}
