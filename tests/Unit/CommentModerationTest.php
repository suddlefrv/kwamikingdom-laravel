<?php

use App\Models\User;
use App\Support\CommentSpamGuard;

it('rejects blocked comment patterns', function () {
    expect(CommentSpamGuard::isSpam('Buy followers now'))->toBeTrue()
        ->and(CommentSpamGuard::isSpam('This is a normal comment'))->toBeFalse()
        ->and(CommentSpamGuard::isSpam('https://one.test https://two.test'))->toBeTrue();
});

it('normalizes legacy permission names', function () {
    $admin = new User(['permission' => 'admin']);
    $moderator = new User(['permission' => 'moderator']);
    $member = new User(['permission' => '0']);

    expect($admin->permission)->toBe(3)
        ->and($moderator->permission)->toBe(1)
        ->and($member->permission)->toBe(0);
});
