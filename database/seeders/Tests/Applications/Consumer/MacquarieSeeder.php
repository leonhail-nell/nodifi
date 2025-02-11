<?php

declare(strict_types=1);

namespace Database\Seeders\Tests\Applications\Consumer;

use App\Enums\LenderSlug;
use App\Nodifi\Enum\Values\LoanType;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;

class MacquarieSeeder extends SubmittableConsumerApplicationsTestSeeder
{
    public function run(): void
    {
        parent::run();

        $this->seedApplication(static::APPLICATION_SECURED_MACQUARIE, 'nod-asset-macquarie', LenderSlug::Macquarie, LoanType::assetFinance());
    }
}
