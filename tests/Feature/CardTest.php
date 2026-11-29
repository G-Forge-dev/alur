<?php

use App\Models\Board;
use App\Models\Card;
use App\Models\Column;
use App\Models\User;

test('a member can add a card to a column', function () {
    ['board' => $board, 'member' => $member] = createBoardWithMembers();

    $column = $board->columns()->create(['name' => 'Akan Dikerjakan', 'position' => 1]);

    $this->actingAs($member)
        ->post(route('columns.cards.store', $column), [
            'title' => 'Kartu baru',
            'description' => 'Deskripsi kartu',
        ])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('cards', [
        'column_id' => $column->id,
        'title' => 'Kartu baru',
    ]);
});

test('a regular member cannot remove a board member', function () {
    ['board' => $board, 'owner' => $owner, 'member' => $member] = createBoardWithMembers();

    $this->actingAs($member)
        ->delete(route('boards.members.destroy', [$board, $owner]))
        ->assertForbidden();

    $this->assertDatabaseHas('board_user', [
        'board_id' => $board->id,
        'user_id' => $owner->id,
    ]);
});

test('a card can be moved to another column at a specific position', function () {
    ['board' => $board, 'member' => $member] = createBoardWithMembers();

    $todo = $board->columns()->create(['name' => 'Akan Dikerjakan', 'position' => 1]);
    $done = $board->columns()->create(['name' => 'Selesai', 'position' => 2]);

    $moving = $todo->cards()->create(['title' => 'Dipindah', 'position' => 0]);
    $todo->cards()->create(['title' => 'Tetap', 'position' => 1]);
    $first = $done->cards()->create(['title' => 'Pertama', 'position' => 0]);
    $last = $done->cards()->create(['title' => 'Terakhir', 'position' => 1]);

    $this->actingAs($member)
        ->put(route('cards.move', $moving), [
            'column_id' => $done->id,
            'position' => 1,
        ])
        ->assertSessionHasNoErrors();

    expect($moving->refresh())
        ->column_id->toBe($done->id)
        ->position->toBe(1);

    expect($done->cards()->pluck('id')->all())
        ->toBe([$first->id, $moving->id, $last->id]);
});

test('a member can comment on a card', function () {
    ['board' => $board, 'member' => $member] = createBoardWithMembers();

    $column = Column::factory()->create(['board_id' => $board->id]);
    $card = Card::factory()->create(['column_id' => $column->id]);

    $this->actingAs($member)
        ->post(route('cards.comments.store', $card), [
            'body' => 'Komentar pertama.',
        ])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('comments', [
        'card_id' => $card->id,
        'user_id' => $member->id,
        'body' => 'Komentar pertama.',
    ]);
});

test('a non member cannot comment on a card', function () {
    ['board' => $board] = createBoardWithMembers();

    $column = Column::factory()->create(['board_id' => $board->id]);
    $card = Card::factory()->create(['column_id' => $column->id]);
    $outsider = User::factory()->create();

    $this->actingAs($outsider)
        ->post(route('cards.comments.store', $card), [
            'body' => 'Komentar asing.',
        ])
        ->assertForbidden();

    $this->assertDatabaseMissing('comments', [
        'card_id' => $card->id,
        'body' => 'Komentar asing.',
    ]);
});

test('a member can move a card via the same endpoint used by drag and drop', function () {
    ['board' => $board, 'member' => $member] = createBoardWithMembers();

    $source = Column::factory()->create(['board_id' => $board->id, 'position' => 1]);
    $target = Column::factory()->create(['board_id' => $board->id, 'position' => 2]);
    $card = Card::factory()->create(['column_id' => $source->id, 'position' => 0]);

    $this->actingAs($member)
        ->put(route('cards.move', $card), [
            'column_id' => $target->id,
            'position' => 0,
        ])
        ->assertSessionHasNoErrors();

    expect($card->refresh()->column_id)->toBe($target->id);
});

test('a card cannot be moved into a column from another board', function () {
    ['board' => $board, 'member' => $member] = createBoardWithMembers();

    $source = Column::factory()->create(['board_id' => $board->id]);
    $card = Card::factory()->create(['column_id' => $source->id]);
    $otherBoard = Board::factory()->create();
    $foreignColumn = Column::factory()->create(['board_id' => $otherBoard->id]);

    $this->actingAs($member)
        ->put(route('cards.move', $card), [
            'column_id' => $foreignColumn->id,
            'position' => 0,
        ])
        ->assertSessionHasErrors('column_id');

    expect($card->refresh()->column_id)->toBe($source->id);
});
