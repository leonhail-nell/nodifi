<?php

namespace Database\Seeders\Tenant\App;

use App\Enums\AuState;
use App\Enums\CreditLicenseSource;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'name' => 'LMG',
                'slug' => 'lmg',
                'themes' => [1],
                'address' => '111 Eagle Street',
                'state' => AuState::QLD->value,
                'abn' => '12345678901',
            ],
            [
                'name' => 'LMG Asset Finance',
                'slug' => 'lmg-asset-finance',
                'themes' => [1],
                'address' => '151 Pirie Street',
                'email' => 'admin@lmg.broker',
                'state' => AuState::SA->value,
                'abn' => '12345678901',
                'platform' => null,
                'settings' => [
                    'canUseEquifax' => true,
                ],
                'credit_license_source' => CreditLicenseSource::Other->value,
            ],
            [
                'name' => 'Agile Finance Co',
                'slug' => 'agile-finance-co',
                'themes' => [1],
                'address' => '3 Fake Street',
                'email' => 'admin@agile.finance',
                'state' => AuState::VIC->value,
                'abn' => '12345678901',
                'platform' => null,
                'credit_license_source' => CreditLicenseSource::Other->value,
            ],
            [
                'name' => 'Magnolia Lane',
                'slug' => 'magnolia-lane',
                'themes' => [1],
                'address' => '2 Fake Street',
                'state' => AuState::NSW->value,
                'abn' => '12345678901',
            ],
            [
                'name' => 'ECarz',
                'slug' => 'ecarz',
                'themes' => [1],
                'address' => '1 Fake Street',
                'state' => AuState::NSW->value,
                'abn' => '12345678901',
            ],
            [
                'name' => 'Aim Finance',
                'slug' => 'aim-finance',
                'themes' => [1],
                'address' => '33 Fake Street',
                'state' => AuState::NSW->value,
                'abn' => '12345678901',
            ],
            [
                'name' => 'Test Finance Company',
                'slug' => 'test-finance',
                'themes' => [1],
                'email' => 'admin@test.finance',
                'address' => '420 Fake Street',
                'state' => AuState::SA->value,
                'abn' => '12345678901',
                'platform' => null,
                'credit_license_source' => CreditLicenseSource::Other->value,
            ],
        ];
    }
}
