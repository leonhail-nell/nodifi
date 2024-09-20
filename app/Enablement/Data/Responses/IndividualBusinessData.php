<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexApplicantData;
use App\ApplicationForms\Incomes\Data\Responses\BusinessIncomeData;
use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Income;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualBusinessData extends Data
{
    public function __construct(
        public string $id,
        public BusinessDetailsData $businessDetails,
        public BusinessChildrenData $businessChildren,
        public BusinessIncomeData $businessIncome,
        public IndexApplicantData $assetsLiabilities,
    ) {}

    public static function fromBusiness(Business $business): self
    {
        return new self(
            id: $business->id,
            businessDetails: BusinessDetailsData::fromBusiness($business),
            businessChildren: BusinessChildrenData::fromBusiness($business),
            businessIncome: BusinessIncomeData::fromIncome($business->businessIncome() ?: Income::make()),
            assetsLiabilities: IndexApplicantData::fromBusiness($business),
        );
    }
}
