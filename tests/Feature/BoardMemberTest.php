<?php

use App\Models\User;

test('inviting an unregistered email fails validation', function () {
    ['board' => $board, 'owner' => $owner] = createBoardWithMembers();

    $this->actingAs($owner)
        ->post(route('boards.members.store', $board), [
            'email' => 'tidak-ada@alur.test',
        ])
        ->assertSessionHasErrors('email');

    expect($board->users()->count())->toBe(2);
});

test('inviting an existing member fails validation', function () {
    ['board' => $board, 'owner' => $owner, 'member' => $member] = createBoardWithMembers();

    $this->actingAs($owner)
        ->post(route('boards.members.store', $board), [
            'email' => $member->email,
        ])
        ->assertSessionHasErrors('email');

    expect($board->users()->whereKey($member->id)->count())->toBe(1);
});

test('an owner can invite a user as a member', function () {
    ['board' => $board, 'owner' => $owner] = createBoardWithMembers();

    $invitee = User::factory()->create();

    $this->actingAs($owner)
        ->post(route('boards.members.store', $board), [
            'email' => $invitee->email,
        ])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('board_user', [
        'board_id' => $board->id,
        'user_id' => $invitee->id,
        'role' => 'member',
    ]);
});
