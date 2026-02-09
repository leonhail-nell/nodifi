<?php

declare(strict_types=1);

namespace Database\Seeders\Tenant\App;

use App\Enums\AuState;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Models\Application\ReferralHubAgreementTerms;
use App\Models\Application\ReferralHubFee;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class ReferralHubSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            // truncate referral hub tables
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            ReferralHubAgreementFee::query()->truncate();
            ReferralHubAgreement::query()->truncate();
            ReferralHubFee::query()->truncate();
            ReferralHub::query()->truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            $groups = Group::query()->whereIn('slug', [
                'lmgaf',
                'ultimo-finance',
                'sadauskas-lending',
            ])->get();

            $lmgaf = ReferralHub::factory()
                ->open()
                ->has(ReferralHubFee::factory([
                    'percentage_fees' => [
                        new PercentageFeeData(
                            amount: 2,
                            maximum: Money::make(1_000),
                        ),
                    ],
                ])->percentage()->commercialAssetCopilot(), 'fees')
                ->create([
                    'group_id' => $groups->firstWhere('slug', 'lmgaf')->id,
                    'name' => $groups->firstWhere('slug', 'lmgaf')->name,
                    'loan_types' => [
                        'Commercial Asset - Copilot',
                    ],
                    'email' => 'admin@lmgasset.broker',
                    'automatically_create_default_agreement' => true,
                    'states' => [
                        AuState::SA->value,
                        AuState::NSW->value,
                        AuState::VIC->value,
                        AuState::NT->value,
                        AuState::QLD->value,
                        AuState::ACT->value,
                        AuState::TAS->value,
                        AuState::WA->value,
                    ],
                    'supports_co_pilot' => true,
                    'automatically_create_default_agreement' => true,
                ]);

            $ultimoFinance = ReferralHub::factory()
                ->open()
                ->has(ReferralHubFee::factory([
                    'percentage_fees' => [
                        new PercentageFeeData(
                            amount: 2,
                            maximum: Money::make(1_000),
                        ),
                    ],
                ])->percentage()->consumerAsset(), 'fees')
                ->has(ReferralHubFee::factory([
                    'percentage_fees' => [
                        new PercentageFeeData(
                            amount: 2,
                            maximum: Money::make(1_000),
                        ),
                    ],
                ])->percentage()->commercialAsset(), 'fees')
                ->has(ReferralHubFee::factory([
                    'percentage_fees' => [
                        new PercentageFeeData(
                            amount: 2,
                            maximum: Money::make(1_000),
                        ),
                    ],
                ])->percentage()->businessFunding(), 'fees')
                ->create([
                    'group_id' => $groups->firstWhere('slug', 'ultimo-finance')->id,
                    'name' => $groups->firstWhere('slug', 'ultimo-finance')->name,
                    'email' => 'admin@ultimo.finance',
                    'automatically_create_default_agreement' => true,
                    'loan_types' => [
                        'Consumer Asset',
                        'Commercial Asset',
                        'Business Funding',
                    ],
                    'states' => [
                        AuState::SA->value,
                        AuState::NSW->value,
                        AuState::VIC->value,
                        AuState::QLD->value,
                    ],
                ]);

            $user = User::firstWhere('email', 'nick@ultimo.accounting');
            $terms = ReferralHubAgreementTerms::default()->first();

            collect([$lmgaf, $ultimoFinance])->map(function (ReferralHub $hub) use ($user, $terms) {
                $agreement = $hub->agreements()->create([
                    'group_id' => $user->defaultGroup->id,
                    'referral_hub_agreement_terms_id' => $terms->id,
                    'rendered_terms' => '',
                    'created_by_id' => $user->id,
                    'executed_by_id' => $user->id,
                    'executed_at' => Date::now(),
                ]);

                $hub->fees->each(fn ($fee) => $agreement->fees()->create([
                    'loan_type' => $fee->loan_type,
                    'fee_type' => $fee->fee_type,
                    'flat_fees' => $fee->flat_fees,
                    'percentage_fees' => $fee->percentage_fees,
                ]));
            });

            ReferralHub::factory()
                ->open()
                ->has(ReferralHubFee::factory([
                    'percentage_fees' => [
                        new PercentageFeeData(
                            amount: 2,
                            maximum: Money::make(1_000),
                        ),
                    ],
                ])->percentage()->consumerAsset(), 'fees')
                ->has(ReferralHubFee::factory([
                    'percentage_fees' => [
                        new PercentageFeeData(
                            amount: 2,
                            maximum: Money::make(1_000),
                        ),
                    ],
                ])->percentage()->commercialAsset(), 'fees')
                ->has(ReferralHubFee::factory([
                    'percentage_fees' => [
                        new PercentageFeeData(
                            amount: 2,
                            maximum: Money::make(1_000),
                        ),
                    ],
                ])->percentage()->businessFunding(), 'fees')
                ->create([
                    'group_id' => $groups->firstWhere('slug', 'sadauskas-lending')->id,
                    'name' => $groups->firstWhere('slug', 'sadauskas-lending')->name,
                    'email' => 'admin@sadauskas.lending',
                    'loan_types' => [
                        'Consumer Asset',
                        'Commercial Asset',
                        'Business Funding',
                    ],
                    'states' => [
                        AuState::SA->value,
                        AuState::NSW->value,
                        AuState::VIC->value,
                        AuState::QLD->value,
                    ],
                ]);
        }
    }
}
