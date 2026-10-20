<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('watched_episodes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // oturum açık kullanıcılar için
            $table->unsignedBigInteger('episode_id');
            $table->integer('seconds')->default(0); // saniye cinsinden
            $table->timestamps();

            $table->unique(['user_id', 'episode_id']); // aynı kullanıcı aynı bölümü bir kere izleyebilir
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watched_episodes');
    }
};
