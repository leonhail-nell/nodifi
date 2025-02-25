<?php

declare(strict_types=1);

namespace App\Leads\Data;

use App\Data\Data;
use App\Models\Application\Lead;

class IntroducerData extends Data
{
    public function __construct(
        public ?string $firstName,
        public ?string $lastName,
        public ?string $email,
        public ?string $phone,
        public ?string $businessName,
        public ?string $businessAbn,
    ) {}

    public static function fromLead(Lead $lead): self
    {
        return new self(
            firstName: $lead->introducer_first_name,
            lastName: $lead->introducer_last_name,
            email: $lead->introducer_email,
            phone: $lead->introducer_phone,
            businessName: $lead->introducer_business_name,
            businessAbn: $lead->introducer_business_abn
        );
    }

    public function businessHash(): string
    {
        return sha1(collect([
            $this->businessName,
            $this->businessAbn,
        ])->filter()
            ->implode('')
        );
    }

    public function individualHash(): string
    {
        return sha1(collect([
            $this->firstName,
            $this->lastName,
            $this->email,
            $this->phone,
        ])->filter()
            ->implode('')
        );
    }

    public function shouldCreate(): bool
    {
        return $this->firstName && $this->lastName && $this->businessName;
    }
}
