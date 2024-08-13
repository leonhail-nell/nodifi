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
            $table->unsignedBigInteger('lender_id')->nullable()->default(null)->change();

            $table->after('url', function (Blueprint $table) {
                $table->string('client_lender_preference')->nullable()->default(null);
                $table->string('why_this_lender')->nullable()->default(null);
                $table->string('looking_for')->nullable()->default(null);
                $table->string('priorities')->nullable()->default(null);
                $table->string('other_priorities')->nullable()->default(null);
                $table->string('needs_objectives')->nullable()->default(null);
                $table->string('client_budgeted_monthly_repayment')->nullable()->default(null);
                $table->string('client_additional_payments')->nullable()->default(null);
                $table->string('client_settlement')->nullable()->default(null);
            });

            $table->text('tmd_client_recommendation_reason_other')->nullable()->default(null)->after('tmd_client_recommendation_reason');
        });
    }
};
