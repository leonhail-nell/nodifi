<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\MyCRM\Data\CreditLicense;
use App\MyCRM\Data\TopLenders;
use App\User;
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

        $this->ensureRequiredInput();
    }

    public function data(): array
    {
        /** @var Group $licensee */
        $licensee = $this->application->group;
        $licenseeLenders = $this->topLenders->licenseeInfo->topLenderList;

        /** @var User $creditRep */
        $creditRep = $this->application->loan_writer;
        $creditRepLenders = $this->topLenders->brokerInfo->topLenderList;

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
            'licenseeLender1' => $licenseeLenders[0]?->lenderName ?? 'N/A',
            'licenseeLender2' => $licenseeLenders[1]?->lenderName ?? 'N/A',
            'licenseeLender3' => $licenseeLenders[2]?->lenderName ?? 'N/A',
            'licenseeLender4' => $licenseeLenders[3]?->lenderName ?? 'N/A',
            'licenseeLender5' => $licenseeLenders[4]?->lenderName ?? 'N/A',
            'licenseeLender6' => $licenseeLenders[5]?->lenderName ?? 'N/A',
            'creditRepName' => $licensee->name,
            'creditRepAbn' => $licensee->abn ?: 'N/A',
            'creditRepCrn' => $this->creditLicense->orgCreditRepresentativeNumber ?: 'N/A',
            'creditRepPhone' => $licensee->phone ?: 'N/A',
            'creditRepAddressLine1' => $licensee->address ?: 'N/A',
            'creditRepAddressLine2' => $licensee->formatAddressLocality(),
            'creditRepEmployeeName' => $creditRep->name ?: 'N/A',
            'creditRepEmployeeAbn' => $creditRep->contractor_abn ?: 'N/A',
            'creditRepEmployeeCrn' => $this->creditLicense->creditRepresentativeNumber ?: 'N/A',
            'creditRepEmployeePhone' => $creditRep->phone ?: 'N/A',
            'creditRepEmployeeEmail' => $creditRep->email,
            'creditRepLender1' => $creditRepLenders[0]?->lenderName ?? 'N/A',
            'creditRepLender2' => $creditRepLenders[1]?->lenderName ?? 'N/A',
            'creditRepLender3' => $creditRepLenders[2]?->lenderName ?? 'N/A',
            'creditRepLender4' => $creditRepLenders[3]?->lenderName ?? 'N/A',
            'creditRepLender5' => $creditRepLenders[4]?->lenderName ?? 'N/A',
            'creditRepLender6' => $creditRepLenders[5]?->lenderName ?? 'N/A',
        ];
    }

    private function ensureRequiredInput(): void
    {
        throw_unless(
            $this->application->group,
            DocumentGenerationFailed::missingData(static::class, 'Application is missing group')
        );

        throw_unless(
            $this->application->loan_writer,
            DocumentGenerationFailed::missingData(static::class, 'Application is missing owner')
        );
    }
}
