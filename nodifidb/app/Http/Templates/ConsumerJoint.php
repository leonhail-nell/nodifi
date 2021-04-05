<?php

use App\Http\Helpers\Business\TemplateHelpers;
use App\Http\Helpers\JsonApi\Resources;

return function($application)
{
    $loanIndividual = TemplateHelpers::attachLoan($application, '2-5', ['finance_for_business_purposes' => 'No']);
    $personIndividual = TemplateHelpers::attachPerson($application, '4-2');

    $applicationPartKind = '3-2';
    TemplateHelpers::relateParts($application, $applicationPartKind, $loanIndividual, $personIndividual, ['priority' => 1]);

    $personIndividual = TemplateHelpers::attachApplicationResource($application, 'people', '4-2', []);

    $applicationPartKind = '3-2';
    TemplateHelpers::relateParts($application, $applicationPartKind, $loanIndividual, $personIndividual, ['priority' => 2]);
};