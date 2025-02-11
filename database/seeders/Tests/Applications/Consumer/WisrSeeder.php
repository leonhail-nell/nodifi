<?php

declare(strict_types=1);

namespace Database\Seeders\Tests\Applications\Consumer;

use App\Enums\LenderSlug;
use App\Nodifi\Enum\Values\LoanType;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;

class WisrSeeder extends SubmittableConsumerApplicationsTestSeeder
{
    public function run(): void
    {
        parent::run();

        $this->seedApplication(static::APPLICATION_SECURED_WISR, 'nod-asset-wisr-auto', LenderSlug::Wisr, LoanType::assetFinance());
        $this->seedApplication(static::APPLICATION_UNSECURED_WISR, 'nod-personal-wisr', LenderSlug::Wisr);
    }
}
