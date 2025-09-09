<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::rename('referral_hubs_agreements', 'referral_hub_agreements');
        Schema::rename('referral_hubs_agreement_terms', 'referral_hub_agreement_terms');
    }
};
