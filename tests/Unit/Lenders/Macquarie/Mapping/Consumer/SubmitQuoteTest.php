<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission\AuthenticateApplication;
use App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission\SubmitQuote as SubmitQuoteAction;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\SubmitQuote;
use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\FinanceType;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Lenders\Integrations\Macquarie\Requests\AuthenticateRequest;
use App\Lenders\Integrations\Macquarie\Requests\SubmitQuoteRequest;
use App\Models\Application\Purchase;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the quote', function () {
    expect(SubmitQuote::fromLoan($this->application->loan)->toArray())->toMatchSnapshot();
});

it('correctly map the asset', function () {
    $quote = SubmitQuote::fromLoan($this->application->loan)->toArray();

    expect($quote)->toHaveKey('assets');
    expect($quote['assets'][0])->toEqualCanonicalizing([
        'year_of_manufacture' => '2019',
        'nvic' => '06E719',
        'odometer_reading' => '5000',
    ]);
});

it('correctly map the asset with null values', function () {
    $this->application->purchases->first()->update([
        'nvic' => null,
        'odometer' => null,
    ]);

    $quote = SubmitQuote::fromLoan($this->application->loan)->toArray();

    expect($this->application->loan->nvic)->toBeNull();
    expect($this->application->loan->odometer)->toBeNull();

    expect($quote)->toHaveKey('assets');

    expect($quote['assets'][0])->toEqualCanonicalizing([
        'year_of_manufacture' => '2019',
        'nvic' => null,
        'odometer_reading' => null,
    ]);
});

it('handles successful submit quote', function () {
    Saloon::fake([
        AuthenticateRequest::class => MockResponse::fixture('successful-macquarie-submit-authentication'),
        SubmitQuoteRequest::class => MockResponse::fixture('successful-macquarie-submit-request'),
    ]);

    $this->invokeAction(AuthenticateApplication::class);
    $this->invokeAction(SubmitQuoteAction::class);

    $response = $this->traveler->getMacquarieQuote()->toArray();

    expect($response)->toBeArray();
    expect($response)->not->toBeEmpty();
    expect($response)->toHaveKey('gross_payment');
});

it('does not send effective rate if consumer app', function () {
    $quote = SubmitQuote::fromLoan($this->application->loan)->toArray();

    expect(FinanceType::fromNodifi($this->application->calculation->application_type))->toBe(FinanceType::consumerLoan());
    $this->assertArrayNotHasKey('effective_rate', $quote);
});

it('maps asset known correctly', function (?string $nvic, string $expected) {
    $this->application->purchases->first()->update([
        'nvic' => $nvic,
    ]);

    expect((string) SubmitQuote::fromLoan($this->application->loan)->toArray()['asset_known'])->toBe($expected);
})->with([
    'nvic is not empty' => ['0DCN23', (string) YesNo::yes()],
    'nvic is empty' => ['', (string) YesNo::no()],
    'nvic is empty-ish' => ['  ', (string) YesNo::no()],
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

    expect(SubmitQuote::fromLoan($this->application->loan))
        ->cashDeposit->toDecimal()->toBe('1000.00')
        ->assetSubtype->toBe(AssetSubtype::motovCarsHireTravellersAu());
});
