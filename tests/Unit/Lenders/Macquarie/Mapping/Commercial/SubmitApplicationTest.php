<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\SubmitApplication;
use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Purchase;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the commercial application', function (string $applicationType) {
    $calc = $this->application->calculation;
    $calc->application_type = $applicationType;
    $calc->save();

    $submitApplication = SubmitApplication::fromApplicationQuote($this->application, $this->quoteResponse())->toArray();

    expect($submitApplication)->toMatchSnapshot();
    expect($submitApplication)->toHaveKey('applicants');
    expect($submitApplication['privacy_disclosure'])->toBe((string) YesNo::yes());
    expect($submitApplication['decision_disclosure'])->toBe((string) YesNo::yes());
})->with([
    'Commercial_Company' => ['Commercial - Company'],
    'Commercial_Partnership' => ['Commercial - Partnership'],
    'Commercial_Trust_Individual_Trustee' => ['Commercial - Trust - Individual Trustee'],
    'Commercial_Trust_Company_Trustee' => ['Commercial - Trust - Company Trustee'],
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
