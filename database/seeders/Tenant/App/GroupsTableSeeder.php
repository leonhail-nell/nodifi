<?php

namespace Database\Seeders\Tenant\App;

use App\Enums\AuState;
use App\Enums\CreditLicenseSource;
use App\Enums\Crm;
use App\Enums\Platform;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'name' => 'Nodifi',
                'slug' => 'nodifi',
                'crm' => Crm::NewCRM->value,
                'platform' => Platform::Nodifi->value,
                'themes' => [1],
                'credit_license_source' => CreditLicenseSource::Other->value,
            ],
            [
                'name' => 'LMGAF',
                'slug' => 'lmgaf',
                'themes' => [1],
                'address' => '111 Eagle Street',
                'state' => AuState::QLD->value,
                'abn' => '12345678901',
                'credit_license_source' => CreditLicenseSource::Other->value,
                'crm' => Crm::NewCRM->value,
                'platform' => Platform::Nodifi->value,
                'email' => 'admin@lmgasset.broker',
            ],
            [
                'name' => 'Ultimo Finance',
                'slug' => 'ultimo-finance',
                'themes' => [1],
                'email' => 'admin@ultimo.finance',
                'address' => '111 Eagle Street',
                'suburb' => 'Brisbane City',
                'state' => AuState::QLD->value,
                'abn' => '12345678901',
                'crm' => Crm::NewCRM->value,
                'platform' => Platform::Nodifi->value,
                'credit_license_source' => CreditLicenseSource::Other->value,
            ],
            [
                'name' => 'Sadauskas Lending',
                'slug' => 'sadauskas-lending',
                'themes' => [1],
                'email' => 'admin@sadauskas.lending',
                'address' => '151 Pirie Street',
                'suburb' => 'Adelaide',
                'state' => AuState::SA->value,
                'abn' => '12345678901',
                'crm' => Crm::NewCRM->value,
                'platform' => Platform::Nodifi->value,
                'credit_license_source' => CreditLicenseSource::Other->value,
            ],
            [
                'name' => 'Ultimo Accounting',
                'slug' => 'ultimo-accounting',
                'themes' => [1],
                'email' => 'admin@ultimo.accounting',
                'address' => '111 Eagle Street',
                'suburb' => 'Brisbane City',
                'state' => AuState::QLD->value,
                'abn' => '12345678901',
                'crm' => null,
                'platform' => Platform::Afx->value,
                'credit_license_source' => CreditLicenseSource::Other->value,
            ],
        ];
    }
}
