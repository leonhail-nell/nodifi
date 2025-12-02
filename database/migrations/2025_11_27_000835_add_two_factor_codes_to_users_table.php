<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table
                ->string('two_factor_notification_code')
                ->after('two_factor_recovery_codes')
                ->nullable();

            $table
                ->timestampTz('two_factor_notification_code_expires_at')
                ->after('two_factor_notification_code')
                ->nullable();
        });
    }
};
