<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration
{
    /**
     * This migration deletes reference to a previously-run migration that was
     * removed as part of the Laravel 11 upgrade. This causes migrations to
     * fail as Laravel 11 doesn't add unique constraints to primary keys.
     */
    public function up(): void
    {
        DB::table('migrations')
            ->where('migration', '2023_11_27_050237_snowflake_table_adjustments')
            ->limit(1)
            ->delete();
    }
};
