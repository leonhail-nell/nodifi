<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\SubmitQuote;
use App\Lenders\Integrations\Macquarie\Enum\FinanceType;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the quote', function () {
    expect(SubmitQuote::fromLoan($this->application->loan)->toArray())->toMatchSnapshot();
});

it('includes effective rate for commercial app', function () {
    $quote = SubmitQuote::fromLoan($this->application->loan)->toArray();

    expect(FinanceType::fromNodifi($this->application->calculation->application_type))->toBe(FinanceType::chattelMortgage());
    expect($quote)->toHaveKey('effective_rate');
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

it('correctly set property ownership', function () {
    expect($this->application->assets->first->isProperty()->toArray())->not->toBeEmpty();

    expect(SubmitQuote::fromLoan($this->application->loan)->toArray()['property_ownership'])->toBe((string) YesNo::yes());
});

it('correctly set property ownership if no assets', function () {
    $this->application->assets()->delete();

    expect(SubmitQuote::fromLoan($this->application->loan)->toArray()['property_ownership'])->toBe((string) YesNo::no());
});
