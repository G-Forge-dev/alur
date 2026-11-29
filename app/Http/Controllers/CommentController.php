<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Card;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class CommentController extends Controller
{
    /**
     * Store a comment on the card.
     */
    public function store(CommentRequest $request, Card $card): RedirectResponse
    {
        $this->authorize('view', $card->column->board);

        $card->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $request->string('body')->toString(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Komentar ditambahkan.']);

        return back();
    }
}
