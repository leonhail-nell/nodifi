<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps residential', function () {
    $residential = Residential::fromPerson($this->application->primaryApplicant())->toArray();

    expect(
        Arr::except(
            $residential,
            ['postal.address']
        )
    )->toMatchSnapshot();

    expect($residential['postal']['address'])->toBeObject();
    expect((array) $residential['postal']['address'])->toBeEmpty();
});
