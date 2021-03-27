<?php

use App\Http\Helpers\Business\TemplateHelpers;
use App\Http\Helpers\JsonApi\Resources;

return function($application)
{
    $loanTrust = TemplateHelpers::attachLoan($application, '2-4', ['finance_for_business_purposes' => 'Yes']);
    $businessTrust = TemplateHelpers::attachBusiness($application, '5-4');

    $applicationPartKind = '3-2';
    TemplateHelpers::relateParts($application, $applicationPartKind, $loanTrust, $businessTrust, ['priority' => 1]);

    $personIndividual = TemplateHelpers::attachPerson($application, '4-2');

    $trusteePartKind = '3-13';
    TemplateHelpers::relateParts($application, $trusteePartKind, $businessTrust, $personIndividual, ['priority' => 1]);
};