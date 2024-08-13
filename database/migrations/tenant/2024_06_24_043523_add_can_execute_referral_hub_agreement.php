<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table
                ->boolean('can_execute_referral_hub_agreement')
                ->default(false)
                ->after('can_use_application_forms');
        });
    }
};
