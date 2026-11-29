<?php

use App\Models\Card;
use App\Models\Column;
use App\Models\Comment;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get(route('boards.index'))
        ->assertRedirect(route('login'));
});

test('non members cannot open a board', function () {
    ['board' => $board] = createBoardWithMembers();

    $outsider = User::factory()->create();

    $this->actingAs($outsider)
        ->get(route('boards.show', $board))
        ->assertForbidden();
});

test('deleting a board also deletes its columns, cards, and comments', function () {
    ['board' => $board, 'owner' => $owner] = createBoardWithMembers();

    $column = Column::factory()->create(['board_id' => $board->id]);
    $card = Card::factory()->create(['column_id' => $column->id]);
    $comment = Comment::factory()->create([
        'card_id' => $card->id,
        'user_id' => $owner->id,
    ]);

    $this->actingAs($owner)
        ->delete(route('boards.destroy', $board))
        ->assertRedirect(route('boards.index'));

    $this->assertDatabaseMissing('boards', ['id' => $board->id]);
    $this->assertDatabaseMissing('columns', ['id' => $column->id]);
    $this->assertDatabaseMissing('cards', ['id' => $card->id]);
    $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
});
