<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\SubmitApplication;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the submit application', function (string $applicationType) {
    $calc = $this->application->calculation;
    $calc->application_type = $applicationType;
    $calc->save();

    $submitApplication = SubmitApplication::fromApplicationQuote($this->application, $this->quoteResponse())->toArray();

    expect($submitApplication)->toMatchSnapshot();
    expect($submitApplication)->toHaveKey('applicants');
    expect($submitApplication)->toHaveKey('quotation');
    expect($submitApplication)->toHaveKey('financial_statement_application');
})->with([
    'Consumer_Individual' => ['Consumer - Individual'],
    'Consumer_Individual_NBS' => ['Consumer - Individual - Non Borrowing Spouse'],
    'Consumer_Joint' => ['Consumer - Joint'],
]);
