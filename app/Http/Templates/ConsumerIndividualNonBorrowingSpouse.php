<?php

use App\Http\Helpers\Business\TemplateHelpers;

return function ($application) {
    $loanIndividual = TemplateHelpers::attachLoan($application, '2-5', ['finance_for_business_purposes' => 'No']);
    $personIndividual = TemplateHelpers::attachPerson($application, '4-2');

    $applicantPartKind = '3-2';
    TemplateHelpers::relateParts($application, $applicantPartKind, $loanIndividual, $personIndividual, ['priority' => 1]);

    $personIndividualNBS = TemplateHelpers::attachApplicationResource($application, 'people', '4-2', []);

    $nonBorrowingSpousePartKind = '3-6';
    TemplateHelpers::relateParts($application, $nonBorrowingSpousePartKind, null, $personIndividualNBS);
};
