<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use Illuminate\Contracts\Support\Arrayable;

final class CreditGuideData implements Arrayable
{
    public function __construct(
        public readonly string $currentDate,
        public readonly ?string $customerName,
        public readonly bool $partnerIsCreditRep,
        public readonly bool $userIsCreditRep,
        public readonly ?string $idrPhone,
        public readonly ?string $idrEmail,
        public readonly ?string $licenseeName,
        public readonly ?string $licenseeAbn,
        public readonly ?string $licenseeAcl,
        public readonly ?string $licenseePhone,
        public readonly ?string $licenseeAddress,
        public readonly ?string $licenseeLender1,
        public readonly ?string $licenseeLender2,
        public readonly ?string $licenseeLender3,
        public readonly ?string $licenseeLender4,
        public readonly ?string $licenseeLender5,
        public readonly ?string $licenseeLender6,
        public readonly ?string $creditRepName,
        public readonly ?string $creditRepAbn,
        public readonly ?string $creditRepCrn,
        public readonly ?string $creditRepPhone,
        public readonly ?string $creditRepAddressLine1,
        public readonly ?string $creditRepAddressLine2,
        public readonly ?string $creditRepEmployeeName,
        public readonly ?string $creditRepEmployeeAbn,
        public readonly ?string $creditRepEmployeeCrn,
        public readonly ?string $creditRepEmployeePhone,
        public readonly ?string $creditRepEmployeeEmail,
        public readonly ?string $creditRepLender1,
        public readonly ?string $creditRepLender2,
        public readonly ?string $creditRepLender3,
        public readonly ?string $creditRepLender4,
        public readonly ?string $creditRepLender5,
        public readonly ?string $creditRepLender6,
    ) {}

    public function toArray()
    {
        return [
            'currentDate' => $this->currentDate,
            'customerName' => $this->customerName,
            'partnerIsCreditRep' => $this->partnerIsCreditRep,
            'userIsCreditRep' => $this->userIsCreditRep,
            'idrPhone' => $this->idrPhone,
            'idrEmail' => $this->idrEmail,
            'licenseeName' => $this->licenseeName,
            'licenseeAbn' => $this->licenseeAbn,
            'licenseeAcl' => $this->licenseeAcl,
            'licenseePhone' => $this->licenseePhone,
            'licenseeAddress' => $this->licenseeAddress,
            'licenseeLender1' => $this->licenseeLender1,
            'licenseeLender2' => $this->licenseeLender2,
            'licenseeLender3' => $this->licenseeLender3,
            'licenseeLender4' => $this->licenseeLender4,
            'licenseeLender5' => $this->licenseeLender5,
            'licenseeLender6' => $this->licenseeLender6,
            'creditRepName' => $this->creditRepName,
            'creditRepAbn' => $this->creditRepAbn,
            'creditRepCrn' => $this->creditRepCrn,
            'creditRepPhone' => $this->creditRepPhone,
            'creditRepAddressLine1' => $this->creditRepAddressLine1,
            'creditRepAddressLine2' => $this->creditRepAddressLine2,
            'creditRepEmployeeName' => $this->creditRepEmployeeName,
            'creditRepEmployeeAbn' => $this->creditRepEmployeeAbn,
            'creditRepEmployeeCrn' => $this->creditRepEmployeeCrn,
            'creditRepEmployeePhone' => $this->creditRepEmployeePhone,
            'creditRepEmployeeEmail' => $this->creditRepEmployeeEmail,
            'creditRepLender1' => $this->creditRepLender1,
            'creditRepLender2' => $this->creditRepLender2,
            'creditRepLender3' => $this->creditRepLender3,
            'creditRepLender4' => $this->creditRepLender4,
            'creditRepLender5' => $this->creditRepLender5,
            'creditRepLender6' => $this->creditRepLender6,
        ];
    }
}
