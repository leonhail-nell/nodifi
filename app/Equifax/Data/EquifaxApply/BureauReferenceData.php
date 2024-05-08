<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Data\Data;
use App\Equifax\Data\Enquiry\CommercialEnquiryData;
use App\Equifax\Data\Enquiry\ConsumerEnquiryData;
use App\Equifax\Data\Enquiry\EnquiryData;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class BureauReferenceData extends Data
{
    public function __construct(
        public ?string $bureauReference,
        #[WithoutValidation]
        public EnquiryData $enquiry,
    ) {
        $this->bureauReference = trim($bureauReference ?: '') ?: null;
    }

    public static function fromRequest(EquifaxApplyFormRequest $request): static
    {
        return new static(
            bureauReference: $request->input('fileNumber'),
            enquiry: match ($request->enum('permissionType', PermissionType::class)) {
                PermissionType::Consumer => ConsumerEnquiryData::from($request),
                PermissionType::Commercial => CommercialEnquiryData::from($request),
            }
        );
    }
}
