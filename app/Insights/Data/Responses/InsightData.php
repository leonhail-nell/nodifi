<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Data\Data;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\Insight;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class InsightData extends Data
{
    public function __construct(
        public string $id,
        public DataSource $dataSource,
        public InsightType $type,
        public bool $isHidden,
        /** @var AccountInsightData|AddressInsightData|CreditInformationInsightData|DriversLicenseInsightData|EmploymentInsightData $data */
        public InsightTypeData $data,
    ) {}

    public static function fromInsight(Insight $insight): self
    {
        return match ($insight->type) {
            InsightType::Account => self::fromAccountInsight($insight),
            InsightType::Address => self::fromAddressInsight($insight),
            InsightType::CreditInformation => self::fromCreditInformationInsight($insight),
            InsightType::DriversLicense => self::fromDriversLicenseInsight($insight),
            InsightType::Employment => self::fromEmploymentInsight($insight),
        };
    }

    public static function fromAccountInsight(Insight $insight): self
    {
        return new self(
            id: $insight->id,
            dataSource: $insight->data_source,
            type: $insight->type,
            isHidden: $insight->is_hidden,
            data: AccountInsightData::fromAccountInsight($insight->asAccount()),
        );
    }

    public static function fromAddressInsight(Insight $insight): self
    {
        return new self(
            id: $insight->id,
            dataSource: $insight->data_source,
            type: $insight->type,
            isHidden: $insight->is_hidden,
            data: AddressInsightData::fromAddressInsight($insight->asAddress())
        );
    }

    public static function fromCreditInformationInsight(Insight $insight): self
    {
        return new self(
            id: $insight->id,
            dataSource: $insight->data_source,
            type: $insight->type,
            isHidden: $insight->is_hidden,
            data: CreditInformationInsightData::fromCreditInformationInsight($insight->asCreditInformation())
        );
    }

    public static function fromDriversLicenseInsight(Insight $insight): self
    {
        return new self(
            id: $insight->id,
            dataSource: $insight->data_source,
            type: $insight->type,
            isHidden: $insight->is_hidden,
            data: DriversLicenseInsightData::fromDriversLicenseInsight($insight->asDriversLicense()),
        );
    }

    public static function fromEmploymentInsight(Insight $insight): self
    {
        return new self(
            id: $insight->id,
            dataSource: $insight->data_source,
            type: $insight->type,
            isHidden: $insight->is_hidden,
            data: EmploymentInsightData::fromEmploymentInsight($insight->asEmployment()),
        );
    }
}
