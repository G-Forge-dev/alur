<?php

namespace App\Http\Controllers;

use App\Http\Requests\BoardMemberRequest;
use App\Models\Board;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class BoardMemberController extends Controller
{
    /**
     * Invite an existing user to the board.
     */
    public function store(BoardMemberRequest $request, Board $board): RedirectResponse
    {
        $this->authorize('manageMembers', $board);

        $user = User::query()
            ->where('email', $request->string('email')->toString())
            ->firstOrFail();

        if ($board->hasMember($user)) {
            throw ValidationException::withMessages([
                'email' => 'User ini sudah menjadi anggota board.',
            ]);
        }

        $board->users()->attach($user->id, ['role' => 'member']);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Anggota berhasil ditambahkan.']);

        return back();
    }

    /**
     * Remove a member from the board.
     */
    public function destroy(Request $request, Board $board, User $user): RedirectResponse
    {
        $this->authorize('manageMembers', $board);

        abort_if($user->is($request->user()), 403, 'Owner tidak dapat menghapus keanggotaannya sendiri.');

        $board->users()->detach($user->id);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Anggota dihapus dari board.']);

        return back();
    }
}
