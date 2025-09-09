<?php

declare(strict_types=1);

use App\Models\Application\ReferralHubAgreement;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration
{
    public function up(): void
    {
        $agreements = ReferralHubAgreement::whereDoesntHave('fees')->get();

        $agreements->each(function (ReferralHubAgreement $agreement) {
            $hub = $agreement->referralHub;

            $hub->fees->map(fn ($fee) => $agreement->fees()->create([
                'referral_hub_agreement_id' => $agreement->id,
                'loan_type' => $fee->loan_type,
                'fee_type' => $fee->fee_type,
                'flat_fees' => $fee->flat_fees,
                'percentage_fees' => $fee->percentage_fees,
            ]));
        });
    }
};
