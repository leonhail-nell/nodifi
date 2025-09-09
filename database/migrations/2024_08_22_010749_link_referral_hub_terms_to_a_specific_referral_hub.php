<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('referral_hub_agreement_terms', function (Blueprint $table) {
            $table
                ->unsignedBigInteger('referral_hub_id')
                ->nullable()
                ->after('available');

            $table
                ->foreign('referral_hub_id')
                ->references('id')
                ->on('referral_hubs');
        });
    }
};
