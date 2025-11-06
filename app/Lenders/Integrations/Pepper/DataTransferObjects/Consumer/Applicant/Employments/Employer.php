<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Employments;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IndustryType;
use App\Models\Application\Income;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class Employer extends DataTransferObject
{
    public ?string $ABN;

    public ?Address $address;

    public ?string $contactName;

    public ?IndustryType $industry;

    public Stringable $mobile;

    public string $name;

    public Stringable $phone;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'industry' => IndustryType::tryFrom($parameters['industry'] ?? ''),
            'mobile' => Str::of($parameters['mobile'])->toMobileNumber(),
            'phone' => Str::of($parameters['phone'])->toAustralianPhoneNumber(),
        ]));
    }

    public static function fromModel(Income $income): self
    {
        return new self([
            'address' => filled($income->address) && $income->isCurrent()
                 ? Address::fromModel($income->address)
                 : null,
            'contactName' => $income->employment_contact_person,
            'name' => $income->entityName() ?: '',
            'industry' => $income->lender_pepper_industry,
            'ABN' => Str::remove(' ', $income->abn ?: ''),
            'mobile' => Str::remove(' ', $income->contact_person_direct_mobile ?: ''),
            'phone' => Str::remove(' ', $income->employment_contact_phone ?: ''),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'address',
        ]);
    }
}
