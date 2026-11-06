<?php

namespace App\Notifications;

use App\Models\Achievement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AchievementUnlocked extends Notification
{
    use Queueable;

    public function __construct(private readonly Achievement $achievement)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'achievement_unlocked',
            'title' => 'Yeni başarım açıldı',
            'achievement' => $this->achievement->title,
            'description' => $this->achievement->description,
            'points' => (int) $this->achievement->points,
        ];
    }
}
