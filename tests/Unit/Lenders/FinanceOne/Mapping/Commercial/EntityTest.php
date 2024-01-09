<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entity;
use App\Lenders\Integrations\FinanceOne\Enum\State;
use App\Models\Application\Reference;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps the entity', function () {
    $entity = Entity::fromBusiness(
        $this->application->primaryBusiness()
    );

    expect($entity->abn)->toBe('85661663681');
    expect($entity->predominantBusinessActivity)->toBe('Test Business');
    expect($entity->tradingName)->toBe('Quantum Inc');
    expect($entity->accountant)->not->toBeNull();
    expect($entity->address)->toBeObject();
});

it('correctly maps the address', function () {
    $entity = Entity::fromBusiness(
        $this->application->primaryBusiness()
    );

    expect($entity->address)->toBeObject();
    expect('262 Marion Road')->toBe($entity->address->street);
    expect('Netley')->toBe($entity->address->suburb);
    expect(State::sa())->toBe($entity->address->state);
    expect('5037')->toBe($entity->address->postcode);
});

it('set the address to empty object if business has no address', function () {
    $business = $this->application->primaryBusiness();
    $business->addresses->first()->delete();

    $entity = Entity::fromBusiness(
        $business->refresh()
    );

    expect($entity->address)->toBeObject();
    expect($entity->address)->not->toBeNull();
});

it('correctly maps the point of contact', function () {
    $this->application->references()->save(
        Reference::factory()->accountant()->create()
    );

    $entity = Entity::fromBusiness(
        $this->application->primaryBusiness()
    );

    expect($entity->accountant)->not->toBeNull();
    expect($entity->accountant->name)->toBe('Accountant');
    expect($entity->accountant->phone)->toBe('0484371494');
    expect($entity->accountant->email)->toBe('accountant@pgatest.com');
});
