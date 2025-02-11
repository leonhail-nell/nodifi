<?php

declare(strict_types=1);

namespace Database\Seeders\Tests\Applications\Consumer;

use App\Enums\LenderSlug;
use App\Nodifi\Enum\Values\LoanType;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;

class PlentiSeeder extends SubmittableConsumerApplicationsTestSeeder
{
    public function run(): void
    {
        parent::run();

        $this->seedApplication(static::APPLICATION_UNSECURED_PLENTI, 'api-personal-plenti', LenderSlug::Plenti);
        $this->seedApplication(static::APPLICATION_SECURED_PLENTI, 'nod-asset-plenti', LenderSlug::Plenti, LoanType::assetFinance());
    }
}
