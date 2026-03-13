<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateDbUser extends Command
{
    protected $signature = 'db:create-user';
    protected $description = 'Додає нового користувача в БД';

    public function handle()
    {
        $username = 'dianasiukalo';
        $password = 'admin';
        
        try {
            $userExists = DB::select("SELECT User FROM mysql.user WHERE User = ?", [$username]);
            if (empty($userExists)) {
                DB::statement("CREATE USER IF NOT EXISTS '{$username}'@'localhost' IDENTIFIED BY '{$password}'");
                DB::statement("GRANT ALL PRIVILEGES ON *.* TO '{$username}'@'localhost'");
                $this->info("✅ Користувач '{$username}' успішно створений!");
            } else {
                $this->warn("⚠️ Користувач '{$username}' вже існує");
            }
            
            $this->info("📝 Дані для підключення:");
            $this->line("   Користувач: {$username}");
            $this->line("   Пароль: {$password}");
            $this->line("   Хост: localhost");
            
        } catch (\Exception $e) {
            $this->error("❌ Помилка: " . $e->getMessage());
        }
    }
}