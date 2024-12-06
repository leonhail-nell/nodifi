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

    public static function creditProposalDisclosure()
    {
        return [
            'currentDate' => [
                'required',
            ],

            'licenseeName' => [
                'required',
            ],
            'licenseeAbn' => [
                'required',
            ],
            'licenseeAcl' => [
                'required',
            ],
            'licenseePhone' => [
                'required',
            ],
            'licenseeAddress' => [
                'required',
            ],

            'partnerName' => [
                'required',
            ],
            'partnerCrn' => [
                'required',
            ],
            'partnerAddressLine1' => [
                'required',
            ],
            'partnerAbn' => [
                'required',
            ],
            'partnerPhone' => [
                'required',
            ],

            'creditRepName' => [
                'required',
            ],
            'creditRepCrn' => [
                'required',
            ],
            'creditRepEmail' => [
                'required',
            ],
            'creditRepPhone' => [
                'required',
            ],

            'applicants' => [
                'required',
            ],
            'applicants.*.name' => [
                'required',
            ],
            'applicants.*.email' => [
                'required',
            ],

            'financier' => [
                'required',
            ],
            'financedAmount' => [
                'required',
            ],
            'financeTerm' => [
                'required',
            ],
            'monthlyRepayment' => [
                'required',
            ],
            'originationFee' => [
                'required',
            ],
            'establishmentFee' => [
                'required',
            ],
            'riskFee' => [
                'required',
            ],
            'ppsrFee' => [
                'required',
            ],
            'totalBankFees' => [
                'required',
            ],

            'referralPayment' => [
                'required',
            ],
            'referralPartner' => [
                'required_if_accepted:referralPayment',
            ],
            'feeEstimate' => [
                'required_with:referralPartner',
            ],
        ];
    }
}
