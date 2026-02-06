<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Group;
use App\MyCRM\Data\Brokers\BrokerLicenseData;
use App\MyCRM\Data\Brokers\TopLenderData;
use App\User;
use Illuminate\Support\Facades\Date;

class MyCRMCreditGuideAndQuote extends CreditGuideAndQuote
{
    public function __construct(
        private string $applicantName,
        private Group $creditRep,
        private User $loanWriter,
        private BrokerLicenseData $creditLicense,
        private TopLenderData $topLenders,
        private ?string $customerSignature = null,
        private ?string $dateSigned = null,
    ) {
        parent::__construct($this->applicantName);

        $this->customerSignature = filled($this->customerSignature) ? $this->customerSignature : '[[s|1]]';
        $this->dateSigned = filled($this->dateSigned) ? $this->dateSigned : '[[d|1]]';

        $this->ensureRequiredInput($creditLicense->isBrokerCreditRepresentative);
    }

    public function data(): array
    {
        $licenseeLenders = $this->topLenders->licenseeInfo->topLenderList;
        $creditRepLenders = $this->creditRep->settings->lenders->topSix;

        return [
            'currentDate' => Date::now()->format('d-m-Y'),
            'customerName' => $this->applicantName,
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
            'creditRepName' => $this->creditRep->legal_name,
            'creditRepAbn' => $this->creditRep->abn,
            'creditRepPhone' => $this->creditRep->phone,
            'creditRepAddressLine1' => $this->creditRep->address,
            'creditRepAddressLine2' => $this->creditRep->formatAddressLocality(),
            'creditRepEmployeeName' => $this->loanWriter->name,
            'creditRepEmployeeAbn' => $this->loanWriter->contractor_abn,
            'creditRepEmployeeCrn' => $this->creditLicense->creditRepresentativeNumber,
            'creditRepEmployeePhone' => $this->loanWriter->phone,
            'creditRepEmployeeEmail' => $this->loanWriter->email,
            'creditRepLender1' => $creditRepLenders[0] ?? null,
            'creditRepLender2' => $creditRepLenders[1] ?? null,
            'creditRepLender3' => $creditRepLenders[2] ?? null,
            'creditRepLender4' => $creditRepLenders[3] ?? null,
            'creditRepLender5' => $creditRepLenders[4] ?? null,
            'creditRepLender6' => $creditRepLenders[5] ?? null,
            'customerSignature' => $this->customerSignature,
            'dateSigned' => $this->dateSigned,
        ];
    }

    private function ensureRequiredInput(bool $isBrokerCreditRepresentative): void
    {
        throw_unless(
            $this->loanWriter->defaultGroup,
            DocumentGenerationFailed::missingData(static::class, 'Application Loan Writer is missing a default group')
        );

        // Users that are not credit representatives do not need to have top 6 lenders on the group, they only need
        // the top 6 on the license directly.
        if ($isBrokerCreditRepresentative) {
            throw_unless(
                $this->loanWriter->defaultGroup->settings->lenders->topSix,
                DocumentGenerationFailed::missingData(static::class, 'Loan writer of application is missing top 6 lenders')
            );

            throw_unless(
                count(array_filter($this->loanWriter->defaultGroup->settings->lenders->topSix)) === 6,
                DocumentGenerationFailed::missingData(static::class, 'Loan writer requires exactly 6 top lenders')
            );
        }
    }
}
