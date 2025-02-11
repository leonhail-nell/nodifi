<?php

declare(strict_types=1);

namespace Database\Seeders\Tests\Applications\Consumer;

use App\Enums\LenderSlug;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;

class MoneyPlaceSeeder extends SubmittableConsumerApplicationsTestSeeder
{
    public function run(): void
    {
        parent::run();

        $this->seedApplication(static::APPLICATION_UNSECURED_MONEY_PLACE, 'api-money-place', LenderSlug::MoneyPlace);
    }
}
