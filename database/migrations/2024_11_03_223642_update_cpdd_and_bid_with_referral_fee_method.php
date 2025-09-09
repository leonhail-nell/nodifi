<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('credit_proposal_disclosures', function (Blueprint $table) {
            $table->string('referral_fee_method')->nullable()->after('referral_fee_estimate');
        });

        Schema::table('bids', function (Blueprint $table) {
            $table->boolean('referral_fee_payment')->nullable()->after('other_priorities');
            $table->string('referral_fee_method')->nullable()->after('referral_fee_estimate');
        });
    }
};
