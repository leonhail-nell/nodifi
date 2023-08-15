<?php

use App\Enums\CreditProposalDisclosureStatus;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_proposal_disclosures', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Application::class);
            $table->foreignIdFor(Lender::class);
            $table->string('document_id')->nullable()->default(null);
            $table->string('status')->default(CreditProposalDisclosureStatus::Current->name);
            $table->string('fingerprint')->nullable()->default(null);
            $table->boolean('tmd_client_fit')->nullable()->default(null);
            $table->text('tmd_client_recommendation_reason')->nullable()->default(null);
            $table->boolean('referral_payment')->nullable()->default(null);
            $table->string('referral_partner_name')->nullable()->default(null);
            $table->decimal('referral_fee_estimate', 10, 2)->nullable()->default(null);
            $table->string('url')->nullable()->default(null);
            $table->datetime('sent_at')->nullable()->default(null);
            $table->datetimes();
        });
    }
};
