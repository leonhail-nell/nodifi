<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\StandardEmployment;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class);

it('correctly maps the standard employment', function () {
    $person = $this->application->getPrimaryPerson();

    $standard = StandardEmployment::fromPerson($person);

    expect($standard->guarantorEmployment->duration)->toBe(142);
    expect($standard->standardEmployments->current->unemployed[0]->duration)->toEqual(142);
    expect($standard->standardEmployments->previous)->toBeObject();

    expect($standard->receivesPaygIncome)->toBeBool();
    expect($standard->receivesPaygIncome)->toBe(false);
});
