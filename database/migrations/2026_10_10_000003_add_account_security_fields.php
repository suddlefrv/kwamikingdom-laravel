<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->string('two_factor_secret', 64)->nullable();
            $table->timestamp('two_factor_enabled_at')->nullable();
            $table->string('security_question')->nullable();
            $table->string('security_answer_hash')->nullable();
        });

        Schema::create('account_devices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->string('session_id', 255)->unique();
            $table->string('device_name', 120);
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('last_seen_at');
            $table->timestamps();
            $table->index('account_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_devices');
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn([
                'two_factor_secret',
                'two_factor_enabled_at',
                'security_question',
                'security_answer_hash',
            ]);
        });
    }
};
