<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Financial;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps financial details', function () {
    expect(Financial::fromPurchase($this->application->purchases->first())->toArray())->toMatchSnapshot();
});
