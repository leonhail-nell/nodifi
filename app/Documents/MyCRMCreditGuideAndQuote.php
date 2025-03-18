<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\MyCRM\Data\Brokers\BrokerLicenseData;
use App\MyCRM\Data\Brokers\TopLenderData;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;

class MyCRMCreditGuideAndQuote extends CreditGuideAndQuote
{
    public function __construct(
        private Application $application,
        private Person|Business $applicant,
        private BrokerLicenseData $creditLicense,
        private TopLenderData $topLenders,
    ) {
        parent::__construct($application, $applicant);

        $this->ensureRequiredInput();
    }

    public function data(): array
    {
        /** @var Group $creditRep */
        $creditRep = $this->application->loan_writer?->defaultGroup;

        /** @var User $creditRepEmployee */
        $creditRepEmployee = $this->application->loan_writer;

        $licenseeLenders = $this->topLenders->licenseeInfo->topLenderList;
        $creditRepLenders = $creditRep->settings->lenders->topSix;

        return [
            'logoPath' => $creditRep->settings->theme->logoPath
                ? Storage::path($creditRep->settings->theme->logoPath)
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
            'licenseeLender1' => ($licenseeLenders[0]->name ?? '') ?: null,
            'licenseeLender2' => ($licenseeLenders[1]->name ?? '') ?: null,
            'licenseeLender3' => ($licenseeLenders[2]->name ?? '') ?: null,
            'licenseeLender4' => ($licenseeLenders[3]->name ?? '') ?: null,
            'licenseeLender5' => ($licenseeLenders[4]->name ?? '') ?: null,
            'licenseeLender6' => ($licenseeLenders[5]->name ?? '') ?: null,
            'creditRepName' => $creditRep->name,
            'creditRepAbn' => $creditRep->abn,
            'creditRepCrn' => $this->creditLicense->orgCreditRepresentativeNumber,
            'creditRepPhone' => $creditRep->phone,
            'creditRepAddressLine1' => $creditRep->address,
            'creditRepAddressLine2' => $creditRep->formatAddressLocality(),
            'creditRepEmployeeName' => $creditRepEmployee->name,
            'creditRepEmployeeAbn' => $creditRepEmployee->contractor_abn,
            'creditRepEmployeeCrn' => $this->creditLicense->creditRepresentativeNumber,
            'creditRepEmployeePhone' => $creditRepEmployee->phone,
            'creditRepEmployeeEmail' => $creditRepEmployee->email,
            'creditRepLender1' => $creditRepLenders[0] ?? null,
            'creditRepLender2' => $creditRepLenders[1] ?? null,
            'creditRepLender3' => $creditRepLenders[2] ?? null,
            'creditRepLender4' => $creditRepLenders[3] ?? null,
            'creditRepLender5' => $creditRepLenders[4] ?? null,
            'creditRepLender6' => $creditRepLenders[5] ?? null,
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

        throw_unless(
            $this->application->loan_writer->defaultGroup,
            DocumentGenerationFailed::missingData(static::class, 'Application Loan Writer is missing a default group')
        );

        throw_unless(
            $this->application->loan_writer->defaultGroup->settings->lenders->topSix,
            DocumentGenerationFailed::missingData(static::class, 'Loan writer of application is missing top 6 lenders')
        );

        throw_unless(
            count(array_filter($this->application->loan_writer->defaultGroup->settings->lenders->topSix)) === 6,
            DocumentGenerationFailed::missingData(static::class, 'Loan writer requires exactly 6 top lenders')
        );
    }
}
