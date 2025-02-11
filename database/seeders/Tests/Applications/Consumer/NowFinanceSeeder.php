<?php

declare(strict_types=1);

namespace Database\Seeders\Tests\Applications\Consumer;

use App\Enums\LenderSlug;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;

class NowFinanceSeeder extends SubmittableConsumerApplicationsTestSeeder
{
    public function run(): void
    {
        parent::run();

        $this->seedApplication(static::APPLICATION_UNSECURED_NOW_FINANCE, 'api-personal-now-finance', LenderSlug::NowFinance);
    }
}
