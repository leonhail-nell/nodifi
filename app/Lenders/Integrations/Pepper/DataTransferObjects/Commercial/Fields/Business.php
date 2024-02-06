<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Pepper\Enum\Commercial\IndustryType;
use App\Lenders\Integrations\Pepper\Enum\Commercial\Title;
use App\Lenders\Integrations\Pepper\Enum\Commercial\YesNo;
use Spatie\DataTransferObject\DataTransferObject;

class Business extends DataTransferObject implements BuildsFromAttributes
{
    public ?IndustryType $industry;

    public ?string $mainBusinessActivity;

    public ?IndustryType $previousIndustry;

    public ?Title $title;

    public ?string $firstName;

    public ?string $lastName;

    public ?string $mobile;

    public ?string $email;

    public ?YesNo $isAuthorisedSignatory;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'industry' => IndustryType::tryFrom($lender['industry'] ?? ''),
            'mainBusinessActivity' => $parameters['nature_of_business'] ?? null,
            'previousIndustry' => IndustryType::tryFrom($lender['previousIndustry'] ?? ''),
            'isAuthorisedSignatory' => ($lender['isAuthorisedSignatory'] ?? null) ? YesNo::tryFrom($lender['isAuthorisedSignatory']) : null,
            'title' => ($lender['title'] ?? null) ? Title::tryFrom($lender['title']) : null,
            'firstName' => $lender['firstName'] ?? null,
            'lastName' => $lender['lastName'] ?? null,
            'mobile' => $lender['mobile'] ?? null,
            'email' => $lender['email'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'isAuthorisedSignatory' => $this->isAuthorisedSignatory->value,
            'industry' => $this->industry->value,
            'previousIndustry' => $this->previousIndustry->value,
            'title' => $this->title->value,
        ];
    }
}
