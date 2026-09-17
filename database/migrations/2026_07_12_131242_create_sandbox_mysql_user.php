<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $password = env('SANDBOX_DB_PASSWORD');
        $user = env('SANDBOX_DB_USERNAME');
        $host = env('SANDBOX_DB_HOST');
        $database = env('SANDBOX_DB_DATABASE');
        DB::unprepared("CREATE USER IF NOT EXISTS '{$user}'@'{$host}' IDENTIFIED BY '{$password}';");
        DB::unprepared("ALTER USER '{$user}'@'{$host}' IDENTIFIED BY '{$password}';");
        DB::unprepared("GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, ALTER, INDEX, CREATE VIEW, SHOW VIEW ON `{$database}`.* TO '{$user}'@'{$host}';");
        DB::unprepared("FLUSH PRIVILEGES;");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $user = 'sandbox_user';
        $host = '127.0.0.1';

        DB::unprepared("DROP USER IF EXISTS '{$user}'@'{$host}';");
        DB::unprepared("FLUSH PRIVILEGES;");
    }
};
