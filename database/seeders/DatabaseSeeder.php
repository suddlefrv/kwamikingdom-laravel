<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        DB::table('accounts')->insert([
            'username' => 'admin',
            'email' => 'admin@kwami.com',
            'permission' => 'admin',
            'password' => Hash::make('password'),
            'created' => now(),
            'lang' => 'en',
            'createip' => '127.0.0.1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('settings')->insert([
            'key' => 'site_title',
            'value' => 'Kwami Kingdom',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $seasonId = DB::table('seasons')->insertGetId([
            'title' => 'Season 1',
            'season' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('episodes')->insert([
            'season_id' => $seasonId,
            'lang' => 'en',
            'title' => 'Episode 1',
            'slug' => 'episode-1',
            'videoSource' => '',
            'cover_image' => null,
            'published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
