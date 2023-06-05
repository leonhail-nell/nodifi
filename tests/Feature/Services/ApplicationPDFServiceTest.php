<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Traits\AppPDF;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

class ApplicationPDFServiceTest extends TenantedTestCase
{
    use AppPDF;

    /** @test */
    public function it_should_only_include_fields_starts_with_living(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();

        $appPDFResult = self::getExpenses($application->expenses);

        $this->assertSame([
            [
                [
                    'Type' => 'Living Child Care Fees',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Education',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Family Maintenance',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Food And Clothing',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Insurance',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Lifestyle',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Other Living Expenses',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Transport',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living TV And Communications',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Utilities And Rates',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
            ],
            '$1,000',
        ], $appPDFResult);
    }

    /** @test */
    public function it_includes_drivers_license_details()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();
        $application->primaryApplicant()->update([
            'drivers_licence_state' => 'South Australia',
            'drivers_licence_expiry' => Date::today()->endOfYear(),
            'drivers_licence_number' => 'AB1234',
            'drivers_licence_card_number' => '10293847',
        ]);

        $appPDFResult = self::getRoleData($application->primaryApplicant(), $application->primaryApplicant()->name(), $application, 'Asset Finance');

        $this->assertSame('South Australia', $appPDFResult['Detailed Information']['Identification']['Drivers Licence State']);
        $this->assertSame('AB1234', $appPDFResult['Detailed Information']['Identification']['Drivers Licence Number']);
        $this->assertSame('10293847', $appPDFResult['Detailed Information']['Identification']['Drivers Licence Card Number']);
        $this->assertSame('31 Dec 2023', $appPDFResult['Detailed Information']['Identification']['Drivers Licence Expiry']);
    }

    /** @test */
    public function it_includes_medicare_details()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();
        $application->primaryApplicant()->update([
            'medicare_number' => '1029384756',
            'medicare_expiry' => today()->endOfYear(),
            'medicare_colour_of_card' => MedicareColourOfCard::green(),
            'medicare_position_on_card' => 1,
        ]);

        $appPDFResult = self::getRoleData($application->primaryApplicant(), $application->primaryApplicant()->name(), $application, 'Asset Finance');

        $this->assertSame('1029384756', $appPDFResult['Detailed Information']['Identification']['Medicare Number']);
        $this->assertSame(1, $appPDFResult['Detailed Information']['Identification']['Medicare Position On Card']);
    }

}
