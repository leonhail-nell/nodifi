<?php

use App\Http\Helpers\Business\TemplateHelpers;

return function($application)
{
    $loanCompany = TemplateHelpers::attachLoan($application, '2-2');
    $businessCompany = TemplateHelpers::attachBusiness($application, '5-2');

    $applicationPartKind = '3-2';
    TemplateHelpers::relateParts($application, $applicationPartKind, $loanCompany, $businessCompany, ['priority' => 1]);
};