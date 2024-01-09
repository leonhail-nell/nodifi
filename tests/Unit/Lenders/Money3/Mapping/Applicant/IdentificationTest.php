<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Identification;
use App\Models\Application\Person;
use Illuminate\Support\Carbon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps identification', function (string $state, string $fromIdentification) {
    Carbon::setTestNow('2023-05-02');

    $person = Person::factory()->{$state}()->create();

    expect(Identification::{$fromIdentification}($person)->toArray())->toMatchSnapshot();
})->with([
    'Drivers Licence' => ['withDriversLicence', 'fromDriversLicense'],
    'Passport' => ['withPassport', 'fromPassport'],
    'Medicare' => ['withMedicare', 'fromMedicareCard'],
]);
