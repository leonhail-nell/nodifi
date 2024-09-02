<?php

declare(strict_types=1);

namespace App\Documents;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\MyCRM\Data\CreditLicense;
use App\MyCRM\Data\TopLenders;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;

class MyCRMCreditGuideAndQuote extends CreditGuideAndQuote
{
    public function __construct(
        private Application $application,
        private Person|Business $applicant,
        private CreditLicense $creditLicense,
        private TopLenders $topLenders,
    ) {
        parent::__construct($application, $applicant);
    }

    public function data(): array
    {
        $topLenders = $this->topLenders->brokerInfo->topLenderList;
        $creditRep = $this->application->group;
        $creditRepEmployee = $this->application->owner;

        return [
            'logoPath' => $this->application->group->settings->theme->logoPath
                ? Storage::path($this->application->group->settings->theme->logoPath)
                : resource_path('/img/logos/lmgaf.png'),
            'currentDate' => Date::now()->format('d-m-Y'),
            'customerName' => $this->applicant->name(),
            'partnerIsCreditRep' => $this->creditLicense->isOrgCreditRepresentative,
            'userIsCreditRep' => $this->creditLicense->isBrokerCreditRepresentative,
            'idrPhone' => $this->creditLicense->idrPhone,
            'idrEmail' => $this->creditLicense->idrEmail,
            'licenseeName' => $this->creditLicense->name,
            'licenseeAbn' => $this->creditLicense->businessNumber,
            'licenseeAcl' => $this->creditLicense->creditLicenseNumber,
            'licenseePhone' => $this->creditLicense->phone,
            'licenseeAddress' => $this->creditLicense->address,
            'licenseeLender1' => $topLenders[0]?->lenderName,
            'licenseeLender2' => $topLenders[1]?->lenderName,
            'licenseeLender3' => $topLenders[2]?->lenderName,
            'licenseeLender4' => $topLenders[3]?->lenderName,
            'licenseeLender5' => $topLenders[4]?->lenderName,
            'licenseeLender6' => $topLenders[5]?->lenderName,
            'creditRepName' => $creditRep->name,
            'creditRepAbn' => $creditRep->abn ?: 'N/A',
            'creditRepCrn' => 'N/A',
            'creditRepPhone' => $creditRep->phone ?: 'N/A',
            'creditRepAddressLine1' => $creditRep->address ?: 'N/A',
            'creditRepAddressLine2' => null,
            'creditRepEmployeeName' => $creditRepEmployee->name ?: 'N/A',
            'creditRepEmployeeAbn' => $creditRepEmployee->contractor_abn ?: 'N/A',
            'creditRepEmployeeCrn' => $this->creditLicense->creditRepresentativeNumber ?: 'N/A',
            'creditRepEmployeePhone' => $creditRepEmployee->phone ?: 'N/A',
            'creditRepEmployeeEmail' => $creditRepEmployee->email,
            'creditRepLender1' => $creditRep->settings->lenders->topSix[0] ?? 'N/A',
            'creditRepLender2' => $creditRep->settings->lenders->topSix[1] ?? 'N/A',
            'creditRepLender3' => $creditRep->settings->lenders->topSix[2] ?? 'N/A',
            'creditRepLender4' => $creditRep->settings->lenders->topSix[3] ?? 'N/A',
            'creditRepLender5' => $creditRep->settings->lenders->topSix[4] ?? 'N/A',
            'creditRepLender6' => $creditRep->settings->lenders->topSix[5] ?? 'N/A',
        ];
    }
}
