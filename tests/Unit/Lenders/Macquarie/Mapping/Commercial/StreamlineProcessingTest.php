<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\StreamlineProcessing;
use App\Lenders\Integrations\Macquarie\Enum\CreditOption;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the streamline processing', function () {
    expect(StreamlineProcessing::fromLoan($this->application->loan)->toArray())
        ->toMatchSnapshot();
});

it('returns financial reference and account reference if loan statement is no', function () {
    $streamline = StreamlineProcessing::fromLoan($this->application->loan)->toArray();

    expect($streamline)->toHaveKey('financial_reference');
    expect($streamline)->toHaveKey('account_reference');
});

it('does not returns financial reference and account reference if loan statement is yes', function () {
    $this->application->loan->update([
        'lender' => [
            'macquarie' => [
                'repaymentAffordability' => YesNo::yes(),
                'creditOption' => CreditOption::commExpress(),
                'loanStatement' => YesNo::yes(),
                'financialReference' => 'FR001',
                'accountReference' => 'sample details',
            ],
        ],
    ]);

    $streamline = StreamlineProcessing::fromLoan($this->application->loan)->toArray();

    $this->assertArrayNotHasKey('financial_reference', $streamline);
    $this->assertArrayNotHasKey('account_reference', $streamline);
});
