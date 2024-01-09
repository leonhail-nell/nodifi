<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\FinancialStatementApplication;
use App\Lenders\Integrations\Macquarie\Enum\ApplicationType;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the financial statement application', function () {
    expect(FinancialStatementApplication::fromApplication($this->application)->toArray())->toMatchSnapshot();
});

it('returns correct application type', function () {
    $financialStatement = FinancialStatementApplication::fromApplication($this->application)->toArray();

    expect(ApplicationType::coBorrowerSpouse()->value)->toBe($financialStatement['application_type']);
});
