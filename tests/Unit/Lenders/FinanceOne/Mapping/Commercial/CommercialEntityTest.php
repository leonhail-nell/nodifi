<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entity;
use App\Lenders\Integrations\FinanceOne\Enum\State;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps the commercial entity', function () {
    $commercialEntity = Entity::fromBusiness(
        $this->application->primaryBusiness()
    );

    expect($commercialEntity->abn)->toBe('85661663681');
    expect($commercialEntity->predominantBusinessActivity)->toBe('Test Business');
    expect($commercialEntity->tradingName)->toBe('Quantum Inc');

    expect($commercialEntity->address)->not->toBeNull();
    expect($commercialEntity->accountant)->toBeObject();
});

it('correctly maps the commercial entity address', function () {
    $commercialEntity = Entity::fromBusiness(
        $this->application->primaryBusiness()
    );

    expect($commercialEntity->address->street)->toBe('262 Marion Road');
    expect($commercialEntity->address->suburb)->toBe('Netley');
    expect($commercialEntity->address->state)->toBe(State::sa());
    expect($commercialEntity->address->postcode)->toEqual(5037);
});
