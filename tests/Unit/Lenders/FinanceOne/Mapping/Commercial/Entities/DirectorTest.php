<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Director;
use App\Lenders\Integrations\FinanceOne\Enum\ContactMethods;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps the director', function () {
    $director = Director::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect(
        Arr::except(
            $director,
            ['residential.postal.address']
        )
    )->toMatchSnapshot();
});

it('correctly maps the directors income', function () {
    $director = Director::fromPerson($this->application->getPrimaryPerson());

    expect($director->employment->standardEmployments->current->unemployed[0]->duration)->toEqual(142);
});

it('correctly maps the director without previous address', function () {
    $director = Director::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect(data_get($director, 'residential.previous'))->toBeEmpty();
});

it('correctly maps the directors contact methods', function () {
    $director = Director::fromPerson($this->application->getPrimaryPerson());

    expect($director->personal->contactMethods[0]->type)->toBe(ContactMethods::mobilePhone());
    expect($director->personal->contactMethods[0]->value)->toEqual('0413688492');
});
