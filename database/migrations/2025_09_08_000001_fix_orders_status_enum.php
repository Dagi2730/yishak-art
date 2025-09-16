<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Skip on SQLite where ALTER MODIFY is unsupported
        if (config('database.default') === 'sqlite') {
            return;
        }

        // Ensure the enum includes all the statuses we use (MySQL)
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','confirmed','processing','shipped','delivered','cancelled','price-request','accepted','completed') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        if (config('database.default') === 'sqlite') {
            return;
        }

        // Revert to a conservative set if needed (keep 'pending' default)
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','confirmed','processing','shipped','delivered','cancelled','accepted','completed') NOT NULL DEFAULT 'pending'");
    }
};


