<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->string('profile_title', 24)->nullable()->after('profile_frame');
            $table->string('profile_badge', 24)->nullable()->after('profile_title');
            $table->string('profile_theme', 24)->nullable()->after('profile_badge');
        });
    }

    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn(['profile_title', 'profile_badge', 'profile_theme']);
        });
    }
};
