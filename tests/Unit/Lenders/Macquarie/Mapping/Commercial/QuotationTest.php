<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Quotation;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the quotation', function () {
    expect(
        Quotation::fromLoanQuote($this->application->loan, $this->quoteResponse())->toArray(),
    )->toMatchSnapshot();
});

it('should return asset cost greater than zero', function () {
    $quotation = Quotation::fromLoanQuote($this->application->loan, $this->quoteResponse())->toArray();

    expect($quotation['asset_cost'])->toBeGreaterThan(0);
});
