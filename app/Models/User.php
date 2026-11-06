<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'accounts'; // 👈 Laravel artık "accounts" tablosunu kullanacak
    public function checkPassword(string $plainPassword): bool
    {
        if (Hash::check($plainPassword, $this->password)) {
            return true;
        }

        // Eğer md5 hash ile eşleşiyorsa:
        if ($this->password === md5($plainPassword)) {
            // Şifreyi artık bcrypt'e geçir
            $this->password = Hash::make($plainPassword);
            $this->save();

            return true;
        }

        return false;
    }
    protected $fillable = [
        'username',
        'email',
        'password',
        'permission',
        'lang',
        'createip',
        'discord_id',
        'discord_username',
        'discord_avatar',
        'experience_points',
        'name_color',
        'profile_frame',
        'profile_title',
        'profile_badge',
        'profile_theme',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'experience_points' => 'integer',
    ];

    public $timestamps = true;

    const CREATED_AT = 'created';
    const UPDATED_AT = 'lastupdate';

    /**
     * Normalize legacy role names before permission checks.
     */
    public function getPermissionAttribute($value): int
    {
        if (is_numeric($value)) {
            return (int) $value;
        }

        return match (strtolower(trim((string) $value))) {
            'admin', 'administrator' => 3,
            'editor', 'authorized' => 2,
            'moderator', 'comment_moderator' => 1,
            default => 0,
        };
    }

    public function isAdmin()
    {
        return $this->permission > 1;
    }
}
