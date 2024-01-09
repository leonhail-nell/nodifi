<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Director;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Partner;
use App\Lenders\Integrations\FinanceOne\Enum\ContactMethods;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps the partner', function () {
    $partner = Partner::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect(
        Arr::except(
            $partner,
            ['residential.postal.address']
        )
    )->toMatchSnapshot();
});

it('correctly maps the partners income', function () {
    $partner = Partner::fromPerson($this->application->getPrimaryPerson());

    expect($partner->employment->standardEmployments->current->unemployed[0]->duration)->toEqual(142);
});

it('correctly maps the partner without previous address', function () {
    $partner = Director::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect(data_get($partner, 'residential.previous'))->toBeEmpty();
});

it('correctly maps the partners contact methods', function () {
    $partner = Director::fromPerson($this->application->getPrimaryPerson());

    expect($partner->personal->contactMethods[0]->type)->toBe(ContactMethods::mobilePhone());
    expect($partner->personal->contactMethods[0]->value)->toEqual('0413688492');
});
