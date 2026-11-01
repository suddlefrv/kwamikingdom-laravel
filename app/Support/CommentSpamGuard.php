<?php

namespace App\Support;

final class CommentSpamGuard
{
    public static function isSpam(string $message): bool
    {
        $urlCount = preg_match_all('~(?:https?://|www\.)\S+~i', $message);
        $hasRepeatedContent = preg_match('/(.)\1{8,}/u', $message) === 1;
        $blockedPattern = preg_match('/(?:buy\s+followers|free\s+crypto|casino\s+bonus|viagra)/iu', $message) === 1;

        return ($urlCount !== false && $urlCount > 1) || $hasRepeatedContent || $blockedPattern;
    }
}
