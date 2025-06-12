<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Contracts;

use App\Nodifi\Lixi\Enum\ApplicantType;

interface Applicant
{
    public function applicantType(): ApplicantType;

    public function businessName(): ?string;

    public function contactEmail(): ?string;

    public function contactFirstName(): ?string;

    public function contactHome(): ?string;

    public function contactLastName(): ?string;

    public function contactMobile(): ?string;

    public function contactOffice(): ?string;

    public function contactOther(): ?string;

    public function hasRelatedPerson(): bool;

    public function identifier(): ?string;

    public function isBusiness(): bool;

    public function isPerson(): bool;

    public function isPrimaryApplicant(): bool;

    public function isSelfEmployed(): bool;

    public function isTrust(): bool;

    public function relatedPerson(): string;
}
