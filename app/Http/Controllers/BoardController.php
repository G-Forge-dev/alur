<?php

namespace App\Http\Controllers;

use App\Http\Requests\BoardRequest;
use App\Models\Board;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class BoardController extends Controller
{
    /**
     * Display the boards the user belongs to.
     */
    public function index(Request $request): Response
    {
        $boards = $request->user()->boards()
            ->withCount(['users', 'cards'])
            ->orderBy('name')
            ->get()
            ->map(function (Board $board): array {
                $pivot = $board->getRelation('pivot');

                return [
                    'id' => $board->id,
                    'name' => $board->name,
                    'members_count' => (int) $board->getAttribute('users_count'),
                    'cards_count' => (int) $board->getAttribute('cards_count'),
                    'role' => $pivot instanceof Pivot ? $pivot->getAttribute('role') : 'member',
                ];
            });

        return Inertia::render('Boards/Index', [
            'boards' => $boards,
        ]);
    }

    /**
     * Store a newly created board with its default columns.
     */
    public function store(BoardRequest $request): RedirectResponse
    {
        $board = DB::transaction(function () use ($request): Board {
            $board = Board::create([
                'name' => $request->string('name')->toString(),
            ]);

            $board->users()->attach($request->user()->id, ['role' => 'owner']);

            foreach (['Akan Dikerjakan', 'Sedang Dikerjakan', 'Selesai'] as $index => $name) {
                $board->columns()->create([
                    'name' => $name,
                    'position' => $index + 1,
                ]);
            }

            return $board;
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Board berhasil dibuat.']);

        return to_route('boards.show', $board);
    }

    /**
     * Display the kanban board.
     */
    public function show(Request $request, Board $board): Response
    {
        $this->authorize('view', $board);

        $board->load(['users', 'columns.cards.comments.user']);

        $user = $request->user();

        $members = $board->users
            ->sortBy('name')
            ->values()
            ->map(function (User $member): array {
                $pivot = $member->getRelation('pivot');

                return [
                    'id' => $member->id,
                    'name' => $member->name,
                    'email' => $member->email,
                    'role' => $pivot instanceof Pivot ? $pivot->getAttribute('role') : 'member',
                ];
            });

        $columns = [];

        foreach ($board->columns as $column) {
            $cards = [];

            foreach ($column->cards as $card) {
                $comments = [];

                foreach ($card->comments as $comment) {
                    $comments[] = [
                        'id' => $comment->id,
                        'body' => $comment->body,
                        'created_at' => $comment->created_at?->toIso8601String(),
                        'user' => [
                            'id' => $comment->user->id,
                            'name' => $comment->user->name,
                        ],
                    ];
                }

                $cards[] = [
                    'id' => $card->id,
                    'column_id' => $card->column_id,
                    'title' => $card->title,
                    'description' => $card->description,
                    'deadline' => $card->deadline?->toDateString(),
                    'position' => $card->position,
                    'comments' => $comments,
                ];
            }

            $columns[] = [
                'id' => $column->id,
                'name' => $column->name,
                'position' => $column->position,
                'cards' => $cards,
            ];
        }

        return Inertia::render('Boards/Show', [
            'board' => [
                'id' => $board->id,
                'name' => $board->name,
                'can' => [
                    'manage' => $user instanceof User && $board->hasOwner($user),
                ],
                'members' => $members,
                'columns' => $columns,
            ],
        ]);
    }

    /**
     * Rename the board.
     */
    public function update(BoardRequest $request, Board $board): RedirectResponse
    {
        $this->authorize('update', $board);

        $board->update([
            'name' => $request->string('name')->toString(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Nama board diperbarui.']);

        return back();
    }

    /**
     * Delete the board.
     */
    public function destroy(Board $board): RedirectResponse
    {
        $this->authorize('delete', $board);

        $board->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Board dihapus.']);

        return to_route('boards.index');
    }
}
