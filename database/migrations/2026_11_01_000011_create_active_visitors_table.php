<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('active_visitors', function (Blueprint $table) {
            $table->string('session_id', 255)->primary();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('country_code', 2)->default('UN')->index();
            $table->timestamp('last_seen_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('active_visitors');
    }
};
