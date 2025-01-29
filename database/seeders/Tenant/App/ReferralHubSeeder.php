<?php

declare(strict_types=1);

namespace Database\Seeders\Tenant\App;

use App\Enums\AuState;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubFee;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferralHubSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            // truncate referral hub tables
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            ReferralHubFee::query()->truncate();
            ReferralHub::query()->truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            $groups = Group::query()->whereIn('slug', [
                'lmg-asset-finance',
                'magnolia-lane',
                'ecarz',
                'aim-finance',
            ])->get();

            ReferralHub::factory()
                ->open()
                ->has(ReferralHubFee::factory([
                    'flat_fees' => [
                        new FlatFeeData(
                            minimumNaf: Money::make(0),
                            maximumNaf: Money::make(24_000),
                            feePaid: Money::make(220)
                        ),
                        new FlatFeeData(
                            minimumNaf: Money::make(24_001),
                            feePaid: Money::make(330)
                        ),
                    ],
                ])->flatFee()->personalLoan(), 'fees')
                ->has(ReferralHubFee::factory([
                    'flat_fees' => [
                        new FlatFeeData(
                            minimumNaf: Money::make(0),
                            maximumNaf: Money::make(24_000),
                            feePaid: Money::make(220)
                        ),
                        new FlatFeeData(
                            minimumNaf: Money::make(24_001),
                            maximumNaf: Money::make(49_000),
                            feePaid: Money::make(330)
                        ),
                        new FlatFeeData(
                            minimumNaf: Money::make(49_001),
                            maximumNaf: Money::make(99_000),
                            feePaid: Money::make(440)
                        ),
                        new FlatFeeData(
                            minimumNaf: Money::make(99_001),
                            feePaid: Money::make(550)
                        ),
                    ],
                ])->flatFee()->consumerAsset(), 'fees')
                ->has(ReferralHubFee::factory([
                    'flat_fees' => [
                        new FlatFeeData(
                            minimumNaf: Money::make(0),
                            maximumNaf: Money::make(24_000),
                            feePaid: Money::make(220)
                        ),
                        new FlatFeeData(
                            minimumNaf: Money::make(24_001),
                            maximumNaf: Money::make(49_000),
                            feePaid: Money::make(330)
                        ),
                        new FlatFeeData(
                            minimumNaf: Money::make(49_001),
                            maximumNaf: Money::make(99_000),
                            feePaid: Money::make(440)
                        ),
                        new FlatFeeData(
                            minimumNaf: Money::make(99_001),
                            feePaid: Money::make(550)
                        ),
                    ],
                ])->flatFee()->commercialAsset(), 'fees')
                ->has(ReferralHubFee::factory([
                    'percentage_fees' => [
                        new PercentageFeeData(
                            amount: 2,
                            maximum: Money::make(1_000),
                        ),
                    ],
                ])->percentage()->businessFunding(), 'fees')
                ->create([
                    'group_id' => $groups->firstWhere('slug', 'lmg-asset-finance')->id,
                    'name' => $groups->firstWhere('slug', 'lmg-asset-finance')->name,
                    'loan_types' => [
                        'Consumer Asset',
                        'Commercial Asset',
                        'Business Funding',
                        'Personal Loan',
                    ],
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
                    'trigger_assister_submission' => true,
                    'automatically_create_default_agreement' => true,
                ]);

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
                    'group_id' => $groups->firstWhere('slug', 'magnolia-lane')->id,
                    'name' => $groups->firstWhere('slug', 'magnolia-lane')->name,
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
                    'group_id' => $groups->firstWhere('slug', 'ecarz')->id,
                    'name' => $groups->firstWhere('slug', 'ecarz')->name,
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
                    'group_id' => $groups->firstWhere('slug', 'aim-finance')->id,
                    'name' => $groups->firstWhere('slug', 'aim-finance')->name,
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
