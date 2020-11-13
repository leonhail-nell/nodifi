<?php

use App\Http\Helpers\Business\TemplateHelpers;
use App\Http\Helpers\JsonApi\Resources;

return function($application)
{
    $loanPartnership = TemplateHelpers::attachLoan($application, '2-3');
    $businessPartnership = TemplateHelpers::attachBusiness($application, '5-3');

    $applicationPartKind = '3-2';
    TemplateHelpers::relateParts($application, $applicationPartKind, $loanPartnership, $businessPartnership, ['priority' => 1]);
};