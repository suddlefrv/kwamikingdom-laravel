<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE migrations MODIFY id INT UNSIGNED NOT NULL AUTO_INCREMENT');

        DB::table('comments')
            ->where('status', 0)
            ->update(['status' => 1]);
    }

    public function down(): void
    {
        DB::table('comments')
            ->where('status', 1)
            ->update(['status' => 0]);
    }
};
