<?php

namespace App\Support;

use App\Models\ExperienceEvent;
use App\Models\Achievement;
use App\Models\Comment;
use App\Models\DailyCheckin;
use App\Models\User;
use App\Models\UserAchievement;
use App\Models\WatchedEpisode;
use App\Models\CommentLike;
use App\Notifications\AchievementUnlocked;
use Illuminate\Support\Facades\DB;

class ExperienceService
{
    public const COMMENT_APPROVED = 'comment_approved';
    public const COMMENT_LIKE_RECEIVED = 'comment_like_received';
    public const DAILY_LOGIN = 'daily_login';
    public const WEEKLY_STREAK = 'weekly_streak';
    public const NAME_COLOR_LEVEL = 5;
    public const PROFILE_FRAME_LEVEL = 7;

    public const PROFILE_FRAMES = [
        'aurora',
        'royal',
        'neon',
    ];

    public const PROFILE_TITLES = [
        'supporter' => ['label' => 'Destekçi', 'level' => 3],
        'special' => ['label' => 'Özel Üye', 'level' => 10],
        'loyal' => ['label' => 'Sadık Üye', 'level' => 20],
        'vip' => ['label' => 'VIP', 'level' => 50],
    ];

    public const PROFILE_BADGES = [
        'supporter' => ['label' => 'Destekçi', 'class' => 'comment-badge--supporter', 'level' => 3],
        'glow' => ['label' => 'Parlayan', 'class' => 'comment-badge--glow', 'level' => 15],
        'vip' => ['label' => 'VIP', 'class' => 'comment-badge--vip', 'level' => 50],
    ];

    public const PROFILE_THEMES = [
        'nebula' => ['label' => 'Nebula', 'level' => 40],
        'royal' => ['label' => 'Royal', 'level' => 40],
        'midnight' => ['label' => 'Midnight', 'level' => 40],
    ];

    public const ACHIEVEMENTS = [
        'first_comment' => ['title' => 'İlk ses', 'description' => 'İlk onaylı yorumunu paylaş.', 'icon' => 'fa-comment', 'points' => 15],
        'ten_comments' => ['title' => 'Sohbetçi', 'description' => '10 onaylı yorum paylaş.', 'icon' => 'fa-comments', 'points' => 30],
        'first_episode' => ['title' => 'İlk keşif', 'description' => 'İlk bölümünü izle.', 'icon' => 'fa-play', 'points' => 10],
        'ten_episodes' => ['title' => 'Kaşif', 'description' => '10 bölüm izle.', 'icon' => 'fa-compass', 'points' => 40],
        'ten_likes_received' => ['title' => 'Sevilen ses', 'description' => 'Yorumlarından 10 beğeni al.', 'icon' => 'fa-heart', 'points' => 35],
        'level_10' => ['title' => 'Yükselen yıldız', 'description' => '10. seviyeye ulaş.', 'icon' => 'fa-star', 'points' => 50],
        'streak_7' => ['title' => 'Kesintisiz', 'description' => '7 günlük giriş serisi tamamla.', 'icon' => 'fa-fire', 'points' => 75],
    ];

    public const REWARDS = [
        ['level' => 3, 'icon' => 'fa-shield-heart', 'title' => 'Topluluk rozeti', 'description' => 'Yorumlarda destekçi rozeti.'],
        ['level' => 5, 'icon' => 'fa-palette', 'title' => 'İsim rengi', 'description' => 'Yorumlarda özel isim rengi seçimi.'],
        ['level' => 7, 'icon' => 'fa-circle-user', 'title' => 'Profil çerçevesi', 'description' => 'Avatarının çevresinde özel çerçeve.'],
        ['level' => 10, 'icon' => 'fa-crown', 'title' => 'Özel unvan', 'description' => 'Profilinde ve yorumlarında özel unvan.'],
        ['level' => 15, 'icon' => 'fa-wand-magic-sparkles', 'title' => 'Parlayan rozet', 'description' => 'Yorumlarda animasyonlu seviye rozeti.'],
        ['level' => 20, 'icon' => 'fa-heart', 'title' => 'Sadık üye', 'description' => 'Topluluğun sadık üyesi rozeti.'],
        ['level' => 25, 'icon' => 'fa-image', 'title' => 'Premium avatar çerçevesi', 'description' => 'Daha gösterişli avatar görünümü.'],
        ['level' => 30, 'icon' => 'fa-bolt', 'title' => 'Erken erişim', 'description' => 'Uygun içeriklerde erken erişim ayrıcalığı.'],
        ['level' => 40, 'icon' => 'fa-moon', 'title' => 'Özel profil teması', 'description' => 'Profilinde özel tema görünümü.'],
        ['level' => 50, 'icon' => 'fa-gem', 'title' => 'VIP / Taç', 'description' => 'Yorumlarda VIP taç rozeti.'],
    ];

    public const NAME_COLORS = [
        '#f6c453',
        '#67e8f9',
        '#a78bfa',
        '#fb7185',
        '#4ade80',
        '#f97316',
    ];

    public function award(User $user, string $eventType, ?int $referenceId, int $points): bool
    {
        return DB::transaction(function () use ($user, $eventType, $referenceId, $points): bool {
            $created = ExperienceEvent::query()->insertOrIgnore([
                'user_id' => $user->id,
                'event_type' => $eventType,
                'reference_id' => $referenceId,
                'points' => $points,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($created === 0) {
                return false;
            }

            User::query()->whereKey($user->id)->increment('experience_points', $points);

            return true;
        });
    }

    public function revoke(User $user, string $eventType, ?int $referenceId): bool
    {
        return DB::transaction(function () use ($user, $eventType, $referenceId): bool {
            $event = ExperienceEvent::query()
                ->where('user_id', $user->id)
                ->where('event_type', $eventType)
                ->where('reference_id', $referenceId)
                ->first();

            if (!$event) {
                return false;
            }

            $event->delete();
            User::query()->whereKey($user->id)->decrement('experience_points', max(0, $event->points));

            return true;
        });
    }

    public function levelFor(int $experience): int
    {
        $level = 1;
        $remaining = max(0, $experience);

        while ($remaining >= $level * 100) {
            $remaining -= $level * 100;
            $level++;
        }

        return $level;
    }

    public function progress(User $user): array
    {
        $experience = max(0, (int) $user->experience_points);
        $level = $this->levelFor($experience);
        $levelStart = $this->pointsForLevel($level);
        $nextLevel = $level + 1;
        $nextThreshold = $this->pointsForLevel($nextLevel);
        $currentProgress = $experience - $levelStart;
        $needed = $nextThreshold - $levelStart;

        return [
            'experience' => $experience,
            'level' => $level,
            'current' => $currentProgress,
            'needed' => $needed,
            'percent' => $needed > 0 ? min(100, (int) round(($currentProgress / $needed) * 100)) : 100,
            'next_level' => $nextLevel,
            'color_unlocked' => $level >= self::NAME_COLOR_LEVEL,
            'frame_unlocked' => $level >= self::PROFILE_FRAME_LEVEL,
            'early_access_unlocked' => $level >= 30,
            'theme_unlocked' => $level >= 40,
            'vip_unlocked' => $level >= 50,
            'rewards' => array_map(
                static fn (array $reward): array => $reward + ['unlocked' => $level >= $reward['level']],
                self::REWARDS
            ),
            'daily_streak' => (int) (DailyCheckin::query()
                ->where('user_id', $user->id)
                ->orderByDesc('checked_in_on')
                ->value('streak') ?? 0),
        ];
    }

    public function checkIn(User $user): array
    {
        $today = now()->startOfDay();
        $existing = DailyCheckin::query()
            ->where('user_id', $user->id)
            ->whereDate('checked_in_on', $today)
            ->first();

        if ($existing) {
            return ['streak' => $existing->streak, 'awarded' => false];
        }

        $previous = DailyCheckin::query()
            ->where('user_id', $user->id)
            ->whereDate('checked_in_on', $today->copy()->subDay())
            ->first();
        $streak = $previous ? $previous->streak + 1 : 1;

        DailyCheckin::create([
            'user_id' => $user->id,
            'checked_in_on' => $today->toDateString(),
            'streak' => $streak,
        ]);

        $points = 5;
        $this->award($user, self::DAILY_LOGIN, $today->timestamp, $points);
        if ($streak % 7 === 0) {
            $this->award($user, self::WEEKLY_STREAK, $today->copy()->startOfWeek()->timestamp, 25);
        }

        $this->syncAchievements($user, $streak);

        return ['streak' => $streak, 'awarded' => true, 'points' => $points];
    }

    public function syncAchievements(User $user, ?int $streak = null): void
    {
        foreach (self::ACHIEVEMENTS as $code => $definition) {
            $achievement = Achievement::query()->updateOrCreate(
                ['code' => $code],
                $definition
            );

            $unlocked = match ($code) {
                'first_comment' => Comment::where('user_id', $user->id)->where('status', 1)->exists(),
                'ten_comments' => Comment::where('user_id', $user->id)->where('status', 1)->count() >= 10,
                'first_episode' => WatchedEpisode::where('user_id', $user->id)->exists(),
                'ten_episodes' => WatchedEpisode::where('user_id', $user->id)->distinct('episode_id')->count('episode_id') >= 10,
                'ten_likes_received' => CommentLike::query()
                    ->join('comments', 'comments.id', '=', 'comment_likes.comment_id')
                    ->where('comments.user_id', $user->id)
                    ->count() >= 10,
                'level_10' => $this->levelFor((int) $user->experience_points) >= 10,
                'streak_7' => ($streak ?? (int) DailyCheckin::where('user_id', $user->id)->max('streak')) >= 7,
                default => false,
            };

            if (!$unlocked || UserAchievement::where('user_id', $user->id)->where('achievement_id', $achievement->id)->exists()) {
                continue;
            }

            UserAchievement::create([
                'user_id' => $user->id,
                'achievement_id' => $achievement->id,
                'unlocked_at' => now(),
            ]);
            $this->award($user, 'achievement_unlocked', $achievement->id, (int) $achievement->points);
            $user->notify(new AchievementUnlocked($achievement));
        }
    }

    public function setLevel(User $user, int $level): void
    {
        DB::transaction(function () use ($user, $level): void {
            $basePoints = (int) ExperienceEvent::query()
                ->where('user_id', $user->id)
                ->where('event_type', '!=', 'admin_adjustment')
                ->sum('points');
            $adjustment = $this->pointsForLevel($level) - $basePoints;

            ExperienceEvent::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'event_type' => 'admin_adjustment',
                    'reference_id' => null,
                ],
                ['points' => $adjustment]
            );

            User::query()
                ->whereKey($user->id)
                ->update(['experience_points' => $this->pointsForLevel($level)]);
        });
    }

    public function pointsForLevel(int $level): int
    {
        return (int) (($level - 1) * $level * 50);
    }

    public function commentReward(int $level): array
    {
        return match (true) {
            $level >= 50 => ['label' => 'VIP', 'class' => 'comment-badge--vip'],
            $level >= 20 => ['label' => 'Sadık üye', 'class' => 'comment-badge--loyal'],
            $level >= 15 => ['label' => 'Parlayan üye', 'class' => 'comment-badge--glow'],
            $level >= 10 => ['label' => 'Özel üye', 'class' => 'comment-badge--special'],
            $level >= 3 => ['label' => 'Destekçi', 'class' => 'comment-badge--supporter'],
            default => ['label' => 'Üye', 'class' => ''],
        };
    }

    public function commentRewardForUser(User $user): array
    {
        $level = $this->levelFor((int) $user->experience_points);
        $reward = $this->commentReward($level);

        if ($user->profile_title
            && isset(self::PROFILE_TITLES[$user->profile_title])
            && $level >= self::PROFILE_TITLES[$user->profile_title]['level']) {
            $reward['label'] = self::PROFILE_TITLES[$user->profile_title]['label'];
        }

        if ($user->profile_badge
            && isset(self::PROFILE_BADGES[$user->profile_badge])
            && $level >= self::PROFILE_BADGES[$user->profile_badge]['level']) {
            $reward['label'] = self::PROFILE_BADGES[$user->profile_badge]['label'];
            $reward['class'] = self::PROFILE_BADGES[$user->profile_badge]['class'];
        }

        return $reward;
    }
}
