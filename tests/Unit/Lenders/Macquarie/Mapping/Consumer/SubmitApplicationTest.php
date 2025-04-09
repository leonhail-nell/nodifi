<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\SubmitApplication;
use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Models\Application\Purchase;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the submit application', function (string $applicationType) {
    $calc = $this->application->calculation;
    $calc->application_type = $applicationType;
    $calc->save();

    $submitApplication = SubmitApplication::fromApplicationQuote($this->application, $this->quoteResponse())->toArray();

    expect($submitApplication)->toMatchSnapshot();
    expect($submitApplication)->toHaveKey('applicants');
    expect($submitApplication)->toHaveKey('quotation');
    expect($submitApplication)->toHaveKey('financial_statement_application');
})->with([
    'Consumer_Individual' => ['Consumer - Individual'],
    'Consumer_Individual_NBS' => ['Consumer - Individual - Non Borrowing Spouse'],
    'Consumer_Joint' => ['Consumer - Joint'],
]);

it('excludes policy purchase', function () {
    $this->application->purchases()->delete();

    $this->application->purchases()->save(
        Purchase::factory()->insurance()->create([
            'cash_deposit' => 5000,
        ])
    );

    $this->application->purchases()->save(
        Purchase::factory()->warranty()->create([
            'cash_deposit' => 5000,
        ])
    );

    $this->application->purchases()->save(
        Purchase::factory()->motorVehicle()->make([
            'cash_deposit' => 1000,
            'lender' => [
                'macquarie' => [
                    'assetSubtype' => AssetSubtype::motovCarsHireTravellersAu(),
                    'lvrBand' => LvrBand::bandA(),
                    'bodyType' => BodyType::sedan(),
                ],
            ],
        ])
    );

    expect(SubmitApplication::fromApplicationQuote($this->application, $this->quoteResponse()))
        ->quotation->cashDeposit->toDecimal()->toBe('1000.00')
        ->assetSubtype->toBe(AssetSubtype::motovCarsHireTravellersAu());
});
