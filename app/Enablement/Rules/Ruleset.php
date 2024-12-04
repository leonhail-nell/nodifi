<?php

declare(strict_types=1);

namespace App\Enablement\Rules;

class Ruleset
{
    public static function privacy(string $prefix = '')
    {
        return [
            'companyLegalEntityName' => 'required',
            'companyAbn' => 'required',
            'companyFullAddress' => 'required',
            'customerPhone' => 'required',
            'customerName' => 'required',
        ];
    }

    public static function creditGuide(): array
    {
        return [
            'customerName' => 'required',
            'creditRepName' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepAbn' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepCrn' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepPhone' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepAddressLine1' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepAddressLine2' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepEmployeeName' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepEmployeeCrn' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepEmployeePhone' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepEmployeeEmail' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender1' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender2' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender3' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender4' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender5' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender6' => [
                'required_if_accepted:userIsCreditRep',
            ],
        ];
    }
}
