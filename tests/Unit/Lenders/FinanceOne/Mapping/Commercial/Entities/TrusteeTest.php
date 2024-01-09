<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Trustee;
use App\Lenders\Integrations\FinanceOne\Enum\ContactMethods;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps the sole trader', function () {
    $trustee = Trustee::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect(
        Arr::except(
            $trustee,
            ['residential.postal.address']
        )
    )->toMatchSnapshot();
});

it('correctly maps the directors contact methods', function () {
    $trustee = Trustee::fromPerson($this->application->getPrimaryPerson());

    expect($trustee->personal->contactMethods[0]->type)->toBe(ContactMethods::mobilePhone());
    expect($trustee->personal->contactMethods[0]->value)->toEqual('0413688492');
});

it('correctly maps the trustee income', function () {
    $trustee = Trustee::fromPerson($this->application->getPrimaryPerson());

    expect($trustee->employment->current->unemployed[0]->duration)->toEqual(142);
});

it('correctly maps the director without previous address', function () {
    $director = Trustee::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect(data_get($director, 'residential.previous'))->toBeEmpty();
});
