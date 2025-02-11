<?php

namespace Tests\Unit\Lenders\MoneyPlace;

use App\Lenders\Integrations\MoneyPlace\Travelers\SubmissionTraveler;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Consumer\MoneyPlaceSeeder;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Group;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

#[Group('Lenders')]
#[Group('Lenders-Submission')]
#[Group('Lenders-MoneyPlace')]
abstract class ApplicationSubmission extends TenantedTestCase
{
    use InvokesActions;

    protected array $seeders = [
        MoneyPlaceSeeder::class,
    ];

    /** @var \App\Lenders\Integrations\MoneyPlace\Travelers\SubmissionTraveler */
    protected $traveler;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2023-07-03');

        $this->traveler = SubmissionTraveler::make(
            Application::firstWhere('guid', MoneyPlaceSeeder::APPLICATION_UNSECURED_MONEY_PLACE)->lenderSubmission
        );
    }
}
