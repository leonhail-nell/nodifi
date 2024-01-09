<?php

declare(strict_types=1);

namespace Database\Seeders\Tests\Applications\Commercial;

use App\Enums\LenderSlug;
use App\Nodifi\Enum\Values\LoanType;
use Database\Seeders\Tests\SubmittableCommercialApplicationsTestSeeder;

class PepperSeeder extends SubmittableCommercialApplicationsTestSeeder
{
    public function run(): void
    {
        parent::run();

        $this->seedApplication(static::APPLICATION_SECURED_PEPPER, LenderSlug::Pepper, LoanType::assetFinance());
    }
}
