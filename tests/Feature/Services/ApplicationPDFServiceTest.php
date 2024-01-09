<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Traits\AppPDF;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AppPDF::class,
)->group('Services');

it('should only include fields starts with living', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerIndividual()->create();

    $appPDFResult = self::getExpenses($application->expenses);

    expect($appPDFResult)->toBe([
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
    ]);
});

it('includes drivers license details', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerIndividual()->create();
    $application->primaryApplicant()->update([
        'drivers_licence_state' => 'South Australia',
        'drivers_licence_expiry' => Date::parse('2023-12-31'),
        'drivers_licence_number' => 'AB1234',
        'drivers_licence_card_number' => '10293847',
    ]);

    $appPDFResult = self::getRoleData($application->primaryApplicant(), $application->primaryApplicant()->name(), $application, 'Asset Finance');

    expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence State'])->toBe('South Australia');
    expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence Number'])->toBe('AB1234');
    expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence Card Number'])->toBe('10293847');
    expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence Expiry'])->toBe('31 Dec 2023');
});

it('includes medicare details', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerIndividual()->create();
    $application->primaryApplicant()->update([
        'medicare_number' => '1029384756',
        'medicare_expiry' => today()->endOfYear(),
        'medicare_colour_of_card' => MedicareColourOfCard::green(),
        'medicare_position_on_card' => 1,
    ]);

    $appPDFResult = self::getRoleData($application->primaryApplicant(), $application->primaryApplicant()->name(), $application, 'Asset Finance');

    expect($appPDFResult['Detailed Information']['Identification']['Medicare Number'])->toBe('1029384756');
    expect($appPDFResult['Detailed Information']['Identification']['Medicare Position On Card'])->toBe(1);
});
