<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Quotation;
use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Purchase;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the quotation', function () {
    expect(Quotation::fromLoanQuote($this->application->loan, $this->quoteResponse())->toArray())->toMatchSnapshot();
});

it('should return asset cost greater than zero', function () {
    $quotation = Quotation::fromLoanQuote($this->application->loan, $this->quoteResponse())->toArray();

    expect($quotation['asset_cost'])->toBeGreaterThan(0);
});

it('maps asset known correctly', function (?string $nvic, string $expected) {
    $this->application->purchases->first()->update(
        [
            'nvic' => $nvic,
        ]
    );

    expect((string) Quotation::fromLoanQuote($this->application->loan, $this->quoteResponse())->toArray()['asset_known'])->toBe($expected);
})->with([
    'nvic is not empty' => ['0DCN23', (string) YesNo::yes()],
    'nvic not empty' => ['', (string) YesNo::no()],
    'nvic is null' => [null, (string) YesNo::no()],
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

    expect(Quotation::fromLoanQuote($this->application->loan->fresh(), $this->quoteResponse()))
        ->cashDeposit->toDecimal()->toBe('1000.00')
        ->assetSubtype->toBe(AssetSubtype::motovCarsHireTravellersAu());
});
