<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->unsignedInteger('experience_points')->default(0);
            $table->string('name_color', 7)->nullable();
        });

        Schema::create('experience_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('event_type', 40);
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->smallInteger('points');
            $table->timestamps();

            $table->unique(['user_id', 'event_type', 'reference_id']);
            $table->index(['user_id', 'created_at']);
        });

        DB::table('comments')
            ->where('status', 1)
            ->whereNotNull('user_id')
            ->whereNull('deleted_at')
            ->select(['id', 'user_id'])
            ->orderBy('id')
            ->eachById(function (object $comment): void {
                DB::table('experience_events')->insertOrIgnore([
                    'user_id' => $comment->user_id,
                    'event_type' => 'comment_approved',
                    'reference_id' => $comment->id,
                    'points' => 10,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        DB::table('comment_likes')
            ->join('comments', 'comments.id', '=', 'comment_likes.comment_id')
            ->where('comments.status', 1)
            ->whereNotNull('comments.user_id')
            ->whereNull('comments.deleted_at')
            ->select([
                'comments.user_id',
                'comment_likes.id',
                'comment_likes.comment_id',
            ])
            ->orderBy('comment_likes.id')
            ->eachById(function (object $like): void {
                DB::table('experience_events')->insertOrIgnore([
                    'user_id' => $like->user_id,
                    'event_type' => 'comment_like_received',
                    'reference_id' => $like->id,
                    'points' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }, column: 'comment_likes.id');

        DB::statement('
            UPDATE accounts
            SET experience_points = COALESCE((
                SELECT SUM(points)
                FROM experience_events
                WHERE experience_events.user_id = accounts.id
            ), 0)
        ');
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_events');

        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn(['experience_points', 'name_color']);
        });
    }
};
