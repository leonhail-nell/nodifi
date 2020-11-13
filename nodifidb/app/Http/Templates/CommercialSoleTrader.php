<?php

use App\Http\Helpers\Business\TemplateHelpers;
use App\Http\Helpers\JsonApi\Resources;

return function($application)
{
    $loanSoleTrader = TemplateHelpers::attachLoan($application, '2-6');
    $personIndividual = TemplateHelpers::attachPerson($application, '4-2');

    $applicationPartKind = '3-2';
    TemplateHelpers::relateParts($application, $applicationPartKind, $loanSoleTrader, $personIndividual, ['priority' => 1]);
};