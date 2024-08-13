<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            $table
                ->string('enterprise_id')
                ->nullable()
                ->after('mycrm_id')
                ->default(null);
        });

        Schema::table('referral_hubs', function (Blueprint $table) {
            $table
                ->json('enterprise_ids')
                ->nullable()
                ->default(null);
        });
    }
};
