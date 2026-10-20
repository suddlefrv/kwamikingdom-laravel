<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class ImportKwamiSQL extends Command
{
    protected $signature = 'kwami:import-sql';
    protected $description = 'Import all kwami.sql content into Laravel database';

    public function handle()
    {
        $path = base_path('sql/kwami.sql');
        $sql = file_get_contents($path);

        DB::unprepared($sql);

        $this->info('All SQL data has been successfully imported.');
    }
}
