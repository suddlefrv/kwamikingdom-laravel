<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('achievements')) {
            Schema::create('achievements', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('title', 120);
                $table->string('description', 255);
                $table->string('icon', 80);
                $table->unsignedInteger('points')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('user_achievements')) {
            Schema::create('user_achievements', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('user_id');
                $table->foreignId('achievement_id')->constrained('achievements')->cascadeOnDelete();
                $table->timestamp('unlocked_at')->useCurrent();
                $table->unique(['user_id', 'achievement_id']);
            });
        } else {
            DB::statement('ALTER TABLE user_achievements MODIFY user_id INT UNSIGNED NOT NULL');
        }

        if (!Schema::hasTable('daily_checkins')) {
            Schema::create('daily_checkins', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('user_id');
                $table->date('checked_in_on');
                $table->unsignedInteger('streak')->default(1);
                $table->timestamps();
                $table->unique(['user_id', 'checked_in_on']);
                $table->index(['user_id', 'checked_in_on']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_checkins');
        Schema::dropIfExists('user_achievements');
        Schema::dropIfExists('achievements');
    }
};
