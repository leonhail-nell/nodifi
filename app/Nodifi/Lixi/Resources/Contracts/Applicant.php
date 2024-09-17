<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Contracts;

use App\Nodifi\Lixi\Enum\ApplicantType;

interface Applicant
{
    public function isPrimaryApplicant(): bool;

    public function isBusiness(): bool;

    public function isSelfEmployed(): bool;

    public function applicantType(): ApplicantType;

    public function contactFirstName(): ?string;

    public function contactLastName(): ?string;

    public function contactEmail(): ?string;

    public function contactMobile(): ?string;

    public function contactHome(): ?string;

    public function contactOffice(): ?string;

    public function contactOther(): ?string;
}
