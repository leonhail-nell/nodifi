<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table
                ->foreignId('referred_to_id')
                ->nullable()
                ->default(null)
                ->before('referred_by_id')
                ->constrained('referral_hubs');
        });

        Schema::table('referral_hubs', function (Blueprint $table) {
            $table
                ->boolean('trigger_assister_submission')
                ->after('supports_co_pilot')
                ->default(false);
        });
    }
};
