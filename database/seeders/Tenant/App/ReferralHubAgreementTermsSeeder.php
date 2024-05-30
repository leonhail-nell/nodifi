<?php

declare(strict_types=1);

namespace Database\Seeders\Tenant\App;

use App\Models\Application\ReferralHubAgreementTerms;
use Illuminate\Database\Seeder;

class ReferralHubAgreementTermsSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            ReferralHubAgreementTerms::factory()->create([
                'name' => 'Referral Hub Agreement Terms - Version 1',
                'available' => false,
            ]);

            ReferralHubAgreementTerms::factory()->create([
                'name' => 'Referral Hub Agreement Terms - Version 2',
                'available' => false,
            ]);

            ReferralHubAgreementTerms::factory()->create([
                'name' => 'Referral Hub Agreement Terms - Version 3',
                'available' => true,
            ]);
        }
    }
}
