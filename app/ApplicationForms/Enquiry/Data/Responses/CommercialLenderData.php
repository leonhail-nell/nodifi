<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Data\Responses;

use App\ApplicationForms\Enquiry\Requests\UpdateEnquiryRequest;
use App\Data\Data;
use App\Models\Application\Lender;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CommercialLenderData extends Data
{
    public function __construct(
        public string $label,
        public string $value,
    ) {
    }

    public static function fromOtherLender(string $otherLender): self
    {
        return new static(
            $otherLender,
            UpdateEnquiryRequest::OTHER_LENDER_VALUE
        );
    }

    public static function fromLender(Lender $lender): self
    {
        return new static(
            $lender->name,
            (string) $lender->id ?: UpdateEnquiryRequest::OTHER_LENDER_VALUE,
        );
    }
}
