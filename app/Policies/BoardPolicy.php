<?php

namespace App\Policies;

use App\Models\Board;
use App\Models\User;

class BoardPolicy
{
    /**
     * Determine whether the user can view the board.
     */
    public function view(User $user, Board $board): bool
    {
        return $board->hasMember($user);
    }

    /**
     * Determine whether the user can update the board.
     */
    public function update(User $user, Board $board): bool
    {
        return $board->hasOwner($user);
    }

    /**
     * Determine whether the user can delete the board.
     */
    public function delete(User $user, Board $board): bool
    {
        return $board->hasOwner($user);
    }

    /**
     * Determine whether the user can manage the board's members.
     */
    public function manageMembers(User $user, Board $board): bool
    {
        return $board->hasOwner($user);
    }
}
