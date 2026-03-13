<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateDatabase extends Command
{
    protected $signature = 'db:create';
    protected $description = 'Створює базу даних';

    public function handle()
    {
        $databaseName = env('DB_DATABASE', 'teachers_db');
        DB::purge('mysql');
        config(['database.connections.mysql.database' => null]);
        DB::statement("CREATE DATABASE IF NOT EXISTS `$databaseName`");
        $this->info("✅ База даних '$databaseName' створена!");
    }
}