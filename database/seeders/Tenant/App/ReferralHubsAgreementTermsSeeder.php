<?php

declare(strict_types=1);

namespace Database\Seeders\Tenant\App;

use App\Models\Application\ReferralHubsAgreementTerms;
use Illuminate\Database\Seeder;

class ReferralHubsAgreementTermsSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            ReferralHubsAgreementTerms::factory()->create([
                'name' => 'Referral Hub Agreement Terms - Version 1',
                'available' => false,
            ]);

            ReferralHubsAgreementTerms::factory()->create([
                'name' => 'Referral Hub Agreement Terms - Version 2',
                'available' => false,
            ]);

            ReferralHubsAgreementTerms::factory()->create([
                'name' => 'Referral Hub Agreement Terms - Version 3',
                'available' => true,
            ]);
        }
    }
}
