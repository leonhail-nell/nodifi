<?php

declare(strict_types=1);

namespace Database\Seeders\Tests\Applications\Consumer;

use App\Enums\LenderSlug;
use App\Nodifi\Enum\Values\LoanType;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;

class PepperSeeder extends SubmittableConsumerApplicationsTestSeeder
{
    public function run(): void
    {
        parent::run();

        $this->seedApplication(static::APPLICATION_SECURED_PEPPER, 'nod-asset-pepper-consumer', LenderSlug::Pepper, LoanType::assetFinance());
    }
}
